<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateBulkOlympiadApplicationRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByEducationManagerRequest;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EducationManagerController extends Controller
{
    public function show(Request $request, string $olympiad)
    {
        $current_olympiad = Olympiad::where('slug', $olympiad)->firstOrFail();
        $olympiadId = $current_olympiad->id;
        $managerId = auth()->user()->educationManager?->id;

        if (!$managerId) {
            abort(403, 'Доступ запрещён');
        }

        $groupIds = OlympiadGroup::where('olympiad_id', $olympiadId)
            ->where('education_manager_id', $managerId)
            ->pluck('id');

        if ($groupIds->isEmpty()) {
            $olympiad_applications = OlympiadApplication::paginate(0);
            return Inertia::render('olympiad/management/education-manager/ShowPage', [
                'applications' => $olympiad_applications,
                'olympiad' => $current_olympiad,
            ]);
        }

        $olympiad_applications = OlympiadApplication::with([
            'participant',
            'participant.user',
            'educationManager',
            'participant.educationSchool',
            'participant.educationDirection',
            'olympiadApplicationDocuments.document',
        ])
            ->where('olympiad_id', $olympiadId)
            ->where('education_manager_id', $managerId)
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

            if ($contestStatus === Status::OUT_OF_CONTEST) {
                $status = Status::OUT_OF_CONTEST;
                $isApproved = true;
                $rejectReason = null;
            } else {
                $isApproved = (bool) $request->education_manager_approved;

                if (!$request->education_manager_reject_reason && $isApproved) {
                    $status = Status::PENDING_OLYMPIAD_MANAGER;
                    $rejectReason = null;
                } else {
                    $status = Status::REJECTED;
                    $rejectReason = $request->education_manager_reject_reason;
                }
            }

            $application->update([
                'contest_status' => $status === Status::REJECTED || $status === Status::OUT_OF_CONTEST ? Status::OUT_OF_CONTEST : Status::IN_CONTEST,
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

            return back()->with('error', 'Возникла ошибка при обновлении заявки, попробуйте позже.');
        }
    }

    public function updateBulk(UpdateBulkOlympiadApplicationRequest $request, string $olympiad)
    {
        $ids = $request->application_ids;
        $olympiadId = DB::table('olympiads')->where('slug', $olympiad)->value('id');

        $payload = [
            'education_manager_reviewed_at' => now(),
            'updated_at' => now(),
        ];

        $isApproved = false;
        $rejectReason = null;

        if ($request->filled('status')) {
            $statusValue = is_object($request->status) ? $request->status->value : $request->status;

            if ($statusValue === (is_object(Status::APPROVED) ? Status::APPROVED : Status::APPROVED)) {
                $payload['status'] = Status::APPROVED;
                $payload['contest_status'] = Status::IN_CONTEST;
                $isApproved = true;
            } elseif ($statusValue === (is_object(Status::REJECTED) ? Status::REJECTED : Status::REJECTED)) {
                $payload['status'] = Status::REJECTED;
                $payload['contest_status'] = Status::OUT_OF_CONTEST;
                $isApproved = false;
                $rejectReason = $request->education_manager_reject_reason;
            } else {
                return back()->with('error', 'Передан некорректный статус заявки.');
            }
        } elseif ($request->filled('contest_status')) {
            $contestValue = is_object($request->contest_status) ? $request->contest_status->value : $request->contest_status;

            if ($contestValue === (is_object(Status::IN_CONTEST) ? Status::IN_CONTEST : Status::IN_CONTEST)) {
                $payload['status'] = Status::PENDING_EDUCATION_MANAGER;
                $payload['contest_status'] = Status::IN_CONTEST;
                $isApproved = true;
            } elseif ($contestValue === (is_object(Status::OUT_OF_CONTEST) ? Status::OUT_OF_CONTEST : Status::OUT_OF_CONTEST)) {
                $payload['status'] = Status::OUT_OF_CONTEST;
                $payload['contest_status'] = Status::OUT_OF_CONTEST;
                $isApproved = true;
            } else {
                return back()->with('error', 'Передан некорректный статус конкурса.');
            }
        } else {
            return back()->with('error', 'Необходимо передать status или contest_status.');
        }

        $payload['education_manager_approved'] = $isApproved;
        $payload['education_manager_reject_reason'] = $rejectReason;

        if ($isApproved) {
            $participantIds = DB::table('olympiad_applications')->whereIn('id', $ids)->pluck('participant_id');
            $hasConflict = DB::table('olympiad_applications')
                ->whereIn('participant_id', $participantIds)
                ->where('olympiad_id', $olympiadId)
                ->whereNotIn('id', $ids)
                ->where('status', is_object(Status::APPROVED) ? Status::APPROVED : Status::APPROVED)
                ->exists();

            if ($hasConflict) {
                return back()->with('error', 'Действие невозможно: участник уже утверждён в другой группе.');
            }
        }

        DB::beginTransaction();
        try {
            DB::table('olympiad_applications')
                ->whereIn('id', $ids)
                ->update($payload);

            $docStatusValue = ($payload['status'] === (is_object(Status::REJECTED) ? Status::REJECTED : Status::REJECTED))
                ? (is_object(Status::REJECTED) ? Status::REJECTED : Status::REJECTED)
                : (is_object(Status::APPROVED) ? Status::APPROVED : Status::APPROVED);

            DB::table('olympiad_application_documents')
                ->whereIn('olympiad_application_id', $ids)
                ->update([
                    'status' => $docStatusValue,
                    'education_manager_approved' => $isApproved,
                    'education_manager_reject_reason' => $rejectReason,
                    'education_manager_reviewed_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::commit();
            return back()->with('success', 'Заявки и документы успешно обновлены.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении: ' . $e->getMessage());
        }
    }
}
