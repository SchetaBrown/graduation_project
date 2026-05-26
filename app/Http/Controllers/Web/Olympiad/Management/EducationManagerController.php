<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByEducationManagerRequest;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EducationManagerController extends Controller
{
    public function show(Request $request, string $olympiad)
    {
        // 1️⃣ Получаем олимпиаду
        $current_olympiad = Olympiad::where('slug', $olympiad)->firstOrFail();
        $olympiadId = $current_olympiad->id;
        $managerId = auth()->user()->educationManager?->id;

        if (!$managerId) {
            abort(403, 'Доступ запрещён');
        }

        // 2️⃣ Получаем ВСЕ группы этого руководителя на эту олимпиаду
        $groupIds = OlympiadGroup::where('olympiad_id', $olympiadId)
            ->where('education_manager_id', $managerId)
            ->pluck('id');

        // Если групп нет → пустая пагинация
        if ($groupIds->isEmpty()) {
            $olympiad_applications = OlympiadApplication::paginate(0);
            return Inertia::render('olympiad/management/education-manager/ShowPage', [
                'applications' => $olympiad_applications,
                'olympiad' => $current_olympiad,
            ]);
        }

        // 3️⃣ Получаем ID участников из этих групп (через пивот)
        $participantIds = DB::table('group_participant')
            ->whereIn('olympiad_group_id', $groupIds)
            ->pluck('participant_id');

        // Если участников нет → пустая пагинация
        if ($participantIds->isEmpty()) {
            $olympiad_applications = OlympiadApplication::paginate(0);
            return Inertia::render('olympiad/management/education-manager/ShowPage', [
                'applications' => $olympiad_applications,
                'olympiad' => $current_olympiad,
            ]);
        }

        // 4️⃣ Получаем заявки ТОЛЬКО для этих участников и этой олимпиады
        $olympiad_applications = OlympiadApplication::with([
            'participant',
            'participant.user',
            'educationManager',
            'participant.educationSchool',
            'participant.educationDirection',
            'olympiadApplicationDocuments.document',
        ])
            ->whereIn('participant_id', $participantIds)
            ->where('olympiad_id', $olympiadId)
            ->filter($request->all())
            ->latest('created_at')
            ->paginate(20);

        return Inertia::render('olympiad/management/education-manager/ShowPage', [
            'applications' => $olympiad_applications,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function update(UpdateOlympiadApplicationByEducationManagerRequest $request, string $olympiad, OlympiadApplication $application)
    {
        try {
            DB::beginTransaction();

            $contestStatus = $request->contest_status;

            if ($contestStatus === 'out_of_contest') {
                $status = 'out_of_contest';
                $isApproved = true;
                $rejectReason = null;
            } else {
                $isApproved = (bool) $request->education_manager_approved;

                if ($isApproved) {
                    $status = 'pending_olympiad_manager';
                    $rejectReason = null;
                } else {
                    $status = 'rejected';
                    $rejectReason = $request->education_manager_reject_reason;
                }
            }

            $application->update([
                'contest_status' => $contestStatus,
                'status' => $status,
                'education_manager_approved' => $isApproved,
                'education_manager_reject_reason' => $rejectReason,
                'education_manager_reviewed_at' => now(),
            ]);

            OlympiadApplicationDocument::where('olympiad_application_id', $application->id)
                ->each(function ($q) use ($status) {
                    $q->update([
                        'status' => $status,
                        'education_manager_approved' => 1,
                        'education_manager_reject_reason' => $request->education_manager_reject_reason ?? null,
                        'education_manager_reviewed_at' => now(),
                    ]);
                });

            DB::commit();
            return redirect()->back()->with('success', 'Заявка и документы успешно обновлены.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Возникла ошибка при обновлении заявки, попробуйте позже');
        }
    }
}
