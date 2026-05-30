<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadDocumentByParticipantRequest;
use App\Models\Document;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class OlympiadDocumentController extends Controller
{
    public function show()
    {
        $applications = OlympiadApplication::with(['olympiad', 'olympiadApplicationDocuments', 'olympiadApplicationDocuments.document'])->where('participant_id', auth()->user()->participant->id ?? null)->paginate(20);
        return Inertia::render('profile/OlympiadApplicationPage', [
            'applications' => $applications
        ]);
    }

    public function update(UpdateOlympiadDocumentByParticipantRequest $request, OlympiadApplication $application)
    {
        $storage = Storage::disk('public');
        $application->loadMissing(['olympiad', 'participant.user']);
        $current_olympiad = Olympiad::where('id', $application->olympiad_id)->first();

        $directory = "documents/participants/olympiads/{$application->olympiad->slug}/{$application->participant->user->login}";
        if (!$storage->exists($directory)) {
            $storage->makeDirectory($directory);
        }

        DB::beginTransaction();
        try {
            $type = $request->document_type;
            $file = $request->file('file');

            $appDoc = OlympiadApplicationDocument::where('olympiad_application_id', $application->id)
                ->whereHas('document', fn($q) => $q->where('type', $type))
                ->first();

            $document = $appDoc?->document;

            if (!$document) {
                $document = Document::create([
                    'user_id' => auth()->id(),
                    'path' => '',
                    'name' => $file->getClientOriginalName(),
                    'type' => $type,
                    'status' => Status::UPLOAD,
                ]);

                OlympiadApplicationDocument::create([
                    'olympiad_application_id' => $application->id,
                    'document_id' => $document->id,
                ]);
            } else {
                if (!empty($document->path) && $storage->exists($document->path)) {
                    $storage->delete($document->path);
                }
            }

            $originalName = $file->getClientOriginalName();
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-.]/u', '_', $originalName);
            $path = $file->storeAs($directory, $safeName, 'public');

            $document->update([
                'path' => $path,
                'name' => $originalName,
                'status' => 'uploaded',
            ]);

            $application->update([
                'status' => 'pending_education_manager',
                'education_manager_approved' => null,
                'education_manager_reject_reason' => null,
                'olympiad_manager_reject_reason' => null,
            ]);

            $application_documents = OlympiadApplicationDocument::where('olympiad_application_id', $application->id)->get();

            foreach ($application_documents as $application_document) {
                $application_document->update([
                    'status' => 'pending_education_manager',
                    'education_manager_reject_reason' => null,
                    'olympiad_manager_reject_reason' => null,
                    'olympiad_manager_approved' => false,
                    'education_manager_approved' => false,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Документ успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();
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
