<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadDocumentByParticipantRequest;
use App\Models\Document;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Throwable;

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

        $directory = "documents/participants/olympiads/{$application->olympiad->slug}/{$application->participant->user->login}";
        if (!$storage->exists($directory)) {
            $storage->makeDirectory($directory);
        }

        DB::beginTransaction();
        try {
            foreach ($request->file('files') as $uploadedFile) {
                $originalName = $uploadedFile->getClientOriginalName();
                $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-.]/u', '_', $originalName);

                $path = $uploadedFile->storeAs($directory, $safeName, 'public');

                $document = Document::create([
                    'user_id' => auth()->id(),
                    'path' => $path,
                    'name' => $originalName,
                    'status' => 'uploaded',
                ]);

                OlympiadApplicationDocument::create([
                    'olympiad_application_id' => $application->id,
                    'document_id' => $document->id,
                    'manager_status' => 'pending',
                    'olympiad_status' => 'pending',
                ]);
            }

            $application->update(['status' => 'pending_education_manager']);

            DB::commit();
            return back()->with('success', 'Документы успешно загружены.');

        } catch (Throwable $e) {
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
            return back()->with('success', 'Документ успешно удалён.');

        } catch (Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Не удалось удалить документ: ' . $e->getMessage());
        }
    }
}
