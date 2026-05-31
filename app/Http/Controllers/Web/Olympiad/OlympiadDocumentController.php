<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadDocumentByParticipantRequest;
use App\Http\Resources\Olympiad\OlympiadParticipantApplicationResource;
use App\Models\Document;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class OlympiadDocumentController extends Controller
{
    public function show(Request $request)
    {
        $applications = OlympiadApplication::with(['olympiad', 'olympiadApplicationDocuments', 'olympiadApplicationDocuments.sampleDocument', 'olympiadApplicationDocuments.updatedDocument', 'educationManager.user'])->filter($request->all())->where('participant_id', auth()->user()->participant->id ?? null)->paginate(20);

        return Inertia::render('profile/OlympiadApplicationPage', [
            'applications' => OlympiadParticipantApplicationResource::collection($applications),
            'filters' => $request->all(),
        ]);
    }

    public function update(UpdateOlympiadDocumentByParticipantRequest $request, OlympiadApplication $application)
    {
        $storage = Storage::disk('public');
        $application->load([
            'olympiad',
            'participant.user',
            'olympiadApplicationDocuments.sampleDocument',
            'olympiadApplicationDocuments.updatedDocument'
        ]);

        $olympiad = $application->olympiad;
        $userLogin = $application->participant->user->login;

        $type = $request->document_type;
        $directory = "documents/participants/olympiads/{$olympiad->slug}/{$userLogin}/updated";

        $storage->makeDirectory($directory);

        DB::beginTransaction();
        try {
            $file = $request->file('file');

            $appDoc = OlympiadApplicationDocument::where('olympiad_application_id', $application->id)
                ->whereHas('sampleDocument', fn($q) => $q->where('type', $type))
                ->firstOrFail();

            if ($appDoc->update_document_id) {
                $signedDoc = Document::find($appDoc->update_document_id);

                if ($signedDoc && $storage->exists($signedDoc->path)) {
                    $storage->delete($signedDoc->path);
                }
            } else {
                $signedDoc = Document::create([
                    'user_id' => auth()->id(),
                    'path' => '',
                    'type' => $type,
                    'status' => 'uploaded',
                ]);

                $appDoc->update(['update_document_id' => $signedDoc->id]);
            }

            $safeName = now()->timestamp . '_' . preg_replace('/[^a-zA-Z0-9_\-.]/u', '_', $file->getClientOriginalName());
            $path = $file->storeAs($directory, $safeName, 'public');

            $signedDoc->update([
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'status' => 'pending_education_manager',
            ]);

            $application->update([
                'status' => 'pending_education_manager',
                'education_manager_approved' => null,
                'education_manager_reject_reason' => null,
                'olympiad_manager_reject_reason' => null,
            ]);

            OlympiadApplicationDocument::where('olympiad_application_id', $application->id)
                ->update([
                    'status' => 'pending_education_manager',
                    'education_manager_approved' => false,
                    'education_manager_reject_reason' => null,
                    'olympiad_manager_approved' => false,
                    'olympiad_manager_reject_reason' => null,
                ]);

            DB::commit();
            return back()->with('success', 'Документ успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();

            \Log::error('Document update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            if (isset($path) && $storage->exists($path)) {
                $storage->delete($path);
            }
            return back()->with('error', 'Ошибка загрузки: ' . $e->getMessage());
        }
    }

    public function destroy(OlympiadApplication $application, int $document_id)
    {
        $storage = Storage::disk('public');

        DB::beginTransaction();
        try {
            $appDoc = $application->olympiadApplicationDocuments()
                ->where('document_id', $document_id)
                ->firstOrFail();


            $document = $appDoc->document;

            if (!empty($document->path) && $storage->exists($document->path)) {
                $storage->delete($document->path);
            }

            $appDoc->delete();

            $document->delete();

            $application->update([
                'status' => 'pending_education_manager'
            ]);

            DB::commit();
            return back()->with('success', 'Документ успешно удалён');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Не удалось удалить документ: ' . $e->getMessage());
        }
    }
}
