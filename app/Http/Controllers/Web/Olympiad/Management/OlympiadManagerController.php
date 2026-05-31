<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Document\Group\UpdateOlympiadGroupDocumentStatusByOlympiadManagerRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByOlympiadManagerRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationDocumentStatusRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationStatusRequest;
use App\Http\Resources\Group\OlympiadGroupResource;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use App\Models\OlympiadGroupDocument;
use Exception;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OlympiadManagerController extends Controller
{
    public function show(string $olympiad)
    {
        $current_olympiad = Olympiad::whereSlug($olympiad)->first();
        $groups = OlympiadGroupResource::collection(
            OlympiadGroup::with([
                'olympiadApplications' => function ($query) {
                    $query->where('education_manager_approved', true)
                        ->with([
                            'participantEducationSchool',
                            'participantEducationDirection',
                            'olympiadApplicationDocuments.updatedDocument'
                        ]);
                },

                'educationManager.user',
                'olympiadGroupDocuments.updatedDocument',
            ])
                ->where('olympiad_id', $current_olympiad->id)
                ->get()
        );



        return Inertia::render('olympiad/management/olympiad-manager/ShowPage', [
            'groups' => $groups,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function showGeneralInfo(string $olympiad)
    {
        $current_olympiad = Olympiad::with(['direction'])->whereSlug($olympiad)->first();
        $groups = OlympiadGroup::with(['educationManager'])->whereHas('olympiad', function ($q) use ($olympiad) {
            $q->whereSlug($olympiad);
        })->get();
        return Inertia::render('olympiad/management/olympiad-manager/GeneralInfoPage', [
            'groups' => $groups,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function update(UpdateOlympiadApplicationStatusRequest $request, string $olympiad, OlympiadApplication $application)
    {
        $isApproved = $request->status === Status::APPROVED;
        $olympiadId = $application->olympiad_id;
        $participantId = $application->participant_id;
        $currentGroupId = $application->olympiad_group_id;

        DB::beginTransaction();
        try {
            if ($isApproved) {
                $docStatuses = $application->olympiadApplicationDocuments()
                    ->pluck('status')
                    ->unique()
                    ->values();

                if ($docStatuses->count() !== 1 || $docStatuses->first() !== Status::APPROVED) {
                    throw new Exception('Невозможно принять заявку: все документы должны быть предварительно одобрены.');
                }

                $hasConflict = DB::table('olympiad_applications')
                    ->where('participant_id', $participantId)
                    ->where('olympiad_id', $olympiadId)
                    ->where('olympiad_group_id', '!=', $currentGroupId)
                    ->where('status', 'approved')
                    ->exists();

                if ($hasConflict) {
                    throw new Exception('Невозможно принять заявку: участник уже утверждён в другой группе.');
                }
            }

            $applicationPayload = [
                'status' => $request->status,
                'contest_status' => $request->status === Status::APPROVED ? 'in_contest' : 'out_of_contest',
                'olympiad_manager_approved' => $isApproved,
                'olympiad_manager_reject_reason' => $isApproved ? null : ($request->olympiad_manager_reject_reason ?? null),
                'olympiad_manager_reviewed_at' => now(),
            ];

            $application->update($applicationPayload);

            $documentPayload = [
                'status' => $request->status,
                'olympiad_manager_approved' => $isApproved,
                'olympiad_manager_reject_reason' => $isApproved ? null : ($request->olympiad_manager_reject_reason ?? null),
                'olympiad_manager_reviewed_at' => now(),
                'updated_at' => now(),
            ];

            $application->olympiadApplicationDocuments()->update($documentPayload);

            DB::commit();
            return back()->with('success', 'Статус заявки и документов успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', "Ошибка при обновлении статуса заявки: {$e->getMessage()}");
        }
    }

    public function updateDocument(UpdateOlympiadApplicationDocumentStatusRequest $request, string $olympiad, string $documentId)
    {
        $document = OlympiadApplicationDocument::findOrFail($documentId);
        DB::beginTransaction();
        try {
            $document->update([
                'olympiad_manager_approved' => $request->status === Status::APPROVED,
                'olympiad_manager_reject_reason' => $request->olympiad_manager_reject_reason ?? null,
                'olympiad_manager_reviewed_at' => now(),
            ]);

            $request->status === Status::APPROVED ? $document->update([
                'status' => Status::APPROVED,
            ]) : $document->update([
                            'status' => Status::REJECTED
                        ]);

            DB::commit();
            return back()->with('success', 'Статус документа успешно обновлён.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении статуса документа.');
        }
    }

    public function updateBulk(UpdateOlympiadApplicationByOlympiadManagerRequest $request, string $olympiad, OlympiadGroup $group)
    {
        $isApproved = $request->status === Status::APPROVED;

        if ($isApproved) {
            $participantIds = DB::table('olympiad_applications')
                ->where('olympiad_group_id', $group->id)
                ->where('olympiad_id', $group->olympiad_id)
                ->pluck('participant_id');

            if ($participantIds->isNotEmpty()) {
                $hasConflict = DB::table('olympiad_applications')
                    ->whereIn('participant_id', $participantIds)
                    ->where('olympiad_id', $group->olympiad_id)
                    ->where('olympiad_group_id', '!=', $group->id)
                    ->where('status', 'approved')
                    ->exists();

                if ($hasConflict) {
                    return back()->with('error', 'Массовое одобрение невозможно: участник уже утверждён в другой группе.');
                }
            }
        }

        DB::beginTransaction();
        try {
            $applicationIds = DB::table('olympiad_applications')
                ->where('olympiad_group_id', $group->id)
                ->where('olympiad_id', $group->olympiad_id)
                ->pluck('id')
                ->toArray();

            if (empty($applicationIds)) {
                return back()->with('error', 'В группе нет заявок для обработки.');
            }

            $updatePayload = [
                'status' => $request->status,
                'contest_status' => $request->status === Status::APPROVED ? 'in_contest' : 'out_of_contest',
                'olympiad_manager_approved' => $isApproved,
                'olympiad_manager_reject_reason' => $isApproved ? null : ($request->olympiad_manager_reject_reason ?? null),
                'olympiad_manager_reviewed_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('olympiad_applications')
                ->whereIn('id', $applicationIds)
                ->update($updatePayload);

            DB::table('olympiad_application_documents')
                ->whereIn('olympiad_application_id', $applicationIds)
                ->update([
                    'status' => $isApproved ? Status::APPROVED : Status::REJECTED,
                    'olympiad_manager_approved' => $isApproved,
                    'olympiad_manager_reviewed_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::commit();
            return back()->with('success', 'Статусы успешно обновлены.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }

    public function updateManagerDocument(UpdateOlympiadGroupDocumentStatusByOlympiadManagerRequest $request, string $olympiad, OlympiadGroupDocument $document)
    {
        $status = $request->status;
        $isApproved = $status === Status::APPROVED;

        DB::beginTransaction();
        try {
            $document->update([
                'status' => $status,
                'olympiad_manager_approved' => $isApproved,
                'olympiad_manager_reject_reason' => $isApproved ? null : $request->olympiad_manager_reject_reason,
                'olympiad_manager_reviewed_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Статус документа успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении статуса.');
        }
    }
}
