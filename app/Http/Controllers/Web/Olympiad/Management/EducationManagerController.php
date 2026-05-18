<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByEducationManagerRequest;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EducationManagerController extends Controller
{
    public function show(Request $request, string $olympiad)
    {
        $current_olympiad = Olympiad::whereSlug($olympiad)->first();
        $olympiad_applications = OlympiadApplication::with(['participant', 'participant.user', 'educationManager.user.documents', 'participant.educationSchool', 'participant.educationDirection', 'participant.user.documents'])->filter($request->all())->whereHas('olympiad', function ($q) use ($olympiad) {
            $q->where('slug', $olympiad);
        })->where('education_manager_id', auth()->user()->educationManager->id ?? null)->paginate(20);

        return Inertia::render('olympiad/management/education-manager/ShowPage', [
            'applications' => $olympiad_applications,
            'olympiad' => $current_olympiad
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

            DB::commit();
            return redirect()->back()->with('success', 'Статус заявки успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Возникла ошибка при обновлении заявки, попробуйте позже');
        }
    }
}
