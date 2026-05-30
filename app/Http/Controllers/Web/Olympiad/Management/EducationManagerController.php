<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Document\Application\UpdateOlympiadGroupDocumentByEducationManagerRequest;
use App\Http\Requests\Update\Olympiad\Application\UpdateBulkOlympiadApplicationContestStatusRequest;
use App\Http\Requests\Update\Olympiad\Application\UpdateOlympiadApplicationContestStatusRequest;
use App\Http\Requests\Update\Olympiad\Group\UpdateOlympiadGroupHotelRequest;
use App\Http\Requests\Update\Olympiad\UpdateBulkOlympiadApplicationRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByEducationManagerRequest;
use App\Http\Resources\Document\OlympiadGroupDocumentResource;
use App\Models\Document;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadGroup;
use App\Models\OlympiadGroupDocument;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class EducationManagerController extends Controller
{
    public function show(Request $request, string $olympiad)
    {
        $current_olympiad = Olympiad::where('slug', $olympiad)->firstOrFail();
        $olympiadId = $current_olympiad->id;
        $managerId = auth()->user()->educationManager?->id;
        $olympiad_group = OlympiadGroup::where('olympiad_id', $olympiadId)->where('education_manager_id', $managerId)->first();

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

        $education_manager_documents = OlympiadGroupDocumentResource::collection(OlympiadGroupDocument::with(['document'])->where('olympiad_group_id', $olympiad_group->id)->get());

        return Inertia::render('olympiad/management/education-manager/ShowPage', [
            'applications' => $olympiad_applications,
            'olympiad' => $current_olympiad,
            'education_manager_documents' => $education_manager_documents,
            'group' => $olympiad_group
        ]);
    }

    public function updateContestStatus(UpdateOlympiadApplicationContestStatusRequest $request, string $olympiad, OlympiadApplication $application)
    {
        $contestStatus = $request->contest_status;

        DB::beginTransaction();
        try {
            $application->update([
                'contest_status' => $contestStatus,
                'status' => $contestStatus === Status::OUT_OF_CONTEST ? Status::OUT_OF_CONTEST : Status::PENDING_EDUCATION_MANAGER,
                'education_manager_reviewed_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Статус конкурса успешно обновлён.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении статуса.');
        }
    }

    public function updateBulkContestStatus(UpdateBulkOlympiadApplicationContestStatusRequest $request, string $olympiad)
    {
        $ids = $request->application_ids;
        $contestStatus = $request->contest_status;

        DB::beginTransaction();
        try {
            $olympiadId = Olympiad::where('slug', $olympiad)->value('id');
            $validCount = OlympiadApplication::where('olympiad_id', $olympiadId)->whereIn('id', $ids)->count();

            if ($validCount !== count($ids)) {
                return back()->with('error', 'Некоторые заявки не принадлежат данной олимпиаде.');
            }

            OlympiadApplication::whereIn('id', $ids)->update([
                'contest_status' => $contestStatus,
                'status' => $contestStatus === Status::OUT_OF_CONTEST ? Status::OUT_OF_CONTEST : Status::PENDING_EDUCATION_MANAGER,
                'education_manager_reviewed_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Статусы конкурса успешно обновлены.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при массовом обновлении.');
        }
    }

    public function update(UpdateOlympiadApplicationByEducationManagerRequest $request, string $olympiad, OlympiadApplication $application)
    {
        $status = $request->status;
        $isRejected = $status === Status::REJECTED;
        $isApproved = !$isRejected;

        $payload = [
            'status' => $status,
            'contest_status' => $isRejected ? Status::OUT_OF_CONTEST : Status::IN_CONTEST,
            'education_manager_approved' => $isApproved,
            'education_manager_reject_reason' => $isRejected ? $request->education_manager_reject_reason : null,
            'education_manager_reviewed_at' => now(),
            'updated_at' => now(),
        ];

        DB::beginTransaction();
        try {
            $application->update($payload);

            DB::table('olympiad_application_documents')
                ->where('olympiad_application_id', $application->id)
                ->update([
                    'status' => $isRejected ? Status::REJECTED : Status::APPROVED,
                    'education_manager_approved' => $isApproved,
                    'education_manager_reject_reason' => $payload['education_manager_reject_reason'],
                    'education_manager_reviewed_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::commit();
            return back()->with('success', 'Статус заявки обновлён.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка обновления заявки.');
        }
    }

    public function updateBulk(UpdateBulkOlympiadApplicationRequest $request, string $olympiad)
    {
        $ids = $request->application_ids;
        $status = $request->status;
        $isRejected = $status === Status::REJECTED;
        $isApproved = !$isRejected;

        $olympiadId = Olympiad::where('slug', $olympiad)->value('id');

        $validCount = DB::table('olympiad_applications')
            ->where('olympiad_id', $olympiadId)
            ->whereIn('id', $ids)
            ->count();

        if ($validCount !== count($ids)) {
            return back()->with('error', 'Некоторые заявки не принадлежат данной олимпиаде.');
        }

        $payload = [
            'status' => $status,
            'contest_status' => $isRejected ? Status::OUT_OF_CONTEST : Status::IN_CONTEST,
            'education_manager_approved' => $isApproved,
            'education_manager_reject_reason' => $isRejected ? $request->education_manager_reject_reason : null,
            'education_manager_reviewed_at' => now(),
            'updated_at' => now(),
        ];

        DB::beginTransaction();
        try {
            DB::table('olympiad_applications')
                ->whereIn('id', $ids)
                ->update($payload);

            DB::table('olympiad_application_documents')
                ->whereIn('olympiad_application_id', $ids)
                ->update([
                    'status' => $isRejected ? Status::REJECTED : Status::APPROVED,
                    'education_manager_approved' => $isApproved,
                    'education_manager_reject_reason' => $payload['education_manager_reject_reason'],
                    'education_manager_reviewed_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::commit();
            return back()->with('success', 'Заявки успешно обновлены.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка массового обновления.');
        }
    }

    public function updateDocument(UpdateOlympiadGroupDocumentByEducationManagerRequest $request, string $olympiad, OlympiadGroupDocument $document)
    {
        $file = $request->file('file');

        $document->load(['olympiadGroup.olympiad', 'olympiadGroup.educationManager.user', 'document']);

        $olympiadSlug = $document->olympiadGroup->olympiad->slug;
        $managerLogin = $document->olympiadGroup->educationManager->user->login;
        $directory = "documents/managers/olympiads/{$olympiadSlug}/{$managerLogin}";

        $safeName = now()->timestamp . '_' . Str::ascii($file->getClientOriginalName());
        $newPath = $file->storeAs($directory, $safeName, 'public');

        DB::beginTransaction();
        try {
            if ($document->document?->path) {
                Storage::disk('public')->delete($document->document->path);
            }

            $document->document->update([
                'path' => $newPath,
                'status' => Status::UPLOAD,
            ]);

            $previousStatus = $document->status;

            if ($previousStatus === Status::REJECTED) {
                $document->update([
                    'status' => Status::PENDING_OLYMPIAD_MANAGER,
                    'olympiad_manager_approved' => false,
                    'olympiad_manager_reject_reason' => null,
                    'olympiad_manager_reviewed_at' => null,
                ]);
            } else {
                $document->update([
                    'olympiad_manager_approved' => ($previousStatus === Status::APPROVED),
                    'olympiad_manager_reject_reason' => null,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Документ успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();
            Storage::disk('public')->delete($newPath ?? null);
            return back()->with('error', 'Ошибка при обработке документа.');
        }
    }

    public function updateHotel(UpdateOlympiadGroupHotelRequest $request, string $olympiad, OlympiadGroup $group)
    {
        $validated = $request->validated();
        $needsHotel = $validated['needs_hotel'];

        try {

            $group->update([
                'needs_hotel' => $needsHotel,
                'participant_count' => $needsHotel ? ($validated['participant_count'] ?? null) : null,
                'check_in' => $needsHotel ? ($validated['check_in'] ?? null) : null,
                'check_out' => $needsHotel ? ($validated['check_out'] ?? null) : null,
            ]);

            return back()->with('success', 'Данные успешно обновлены.');
        } catch (Exception $e) {
            return back()->with('error', 'Ошибка при сохранении данных об отеле.');
        }
    }
}
