<?php

namespace App\Http\Controllers\Web\Olympiad;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\Olympiad\StoreOlympiadApplicationRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadDocumentByParticipantRequest;
use App\Models\Document;
use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use App\Models\Participant;
use App\Services\PdfDocumentService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Throwable;

class OlympiadApplicationController extends Controller
{
    public function create(string $olympiad)
    {
        $olympiad = Olympiad::with(['direction'])->whereSlug($olympiad)->first();
        $participant = Participant::with(['user', 'educationSchool', 'educationDirection'])->whereHas('user', function ($q) {
            $q->where('email', auth()->user()->email);
        })->first();

        $education_managers = $participant
            ? EducationManager::where('education_school_id', $participant->education_school_id)
                ->where('is_verified_by_admin', true)
                ->get()
                ->map(function ($manager) {
                    $user = $manager->user;
                    return [
                        'id' => $manager->id,
                        'full_name' => "{$user->fullName} ({$user->login})",
                    ];
                })
            : collect();

        return Inertia::render('olympiad/register/CreatePage', compact(['education_managers', 'olympiad', 'participant']));
    }

    public function show()
    {
        $applications = OlympiadApplication::with(['olympiad', 'olympiadApplicationDocuments', 'olympiadApplicationDocuments.document'])->where('participant_id', auth()->user()->participant->id ?? null)->paginate(20);
        return Inertia::render('profile/OlympiadApplicationPage', [
            'applications' => $applications
        ]);
    }

    public function store(StoreOlympiadApplicationRequest $request, string $olympiad)
    {
        $participant = Participant::findOrFail($request->participant_id);
        $current_olympiad = Olympiad::where('slug', $olympiad)->firstOrFail();

        $pdf_service = app(PdfDocumentService::class);

        try {
            if (Carbon::now()->greaterThan($current_olympiad->reg_end)) {
                throw new Exception('Регистрация на эту олимпиаду завершена.');
            }

            $existingApplication = OlympiadApplication::where('participant_id', $request->participant_id)
                ->where('olympiad_id', $current_olympiad->id)
                ->first();

            if ($existingApplication) {
                throw new Exception('Заявка на эту олимпиаду уже была подана ранее.');
            }

            DB::beginTransaction();

            $olympiad_application = OlympiadApplication::create([
                'participant_id' => $request->participant_id,
                'olympiad_id' => $current_olympiad->id,
                'education_manager_id' => $request->education_manager_id,
                'qualification_score' => $request->qualification_score ?? 0,
                'contest_status' => $request->contest_status ?? 'in_contest',
                'status' => 'pending_education_manager',
            ]);

            $group = OlympiadGroup::where('olympiad_id', $current_olympiad->id)->where('education_manager_id', $request->education_manager_id)->first();
            $group->participants()->attach($request->participant_id);

            $pdf_service->generateParticipantApplication($olympiad_application);
            $pdf_service->generateConsentParticipant($participant, $current_olympiad);

            DB::commit();

            return redirect()->route('olympiads.show', ['olympiad' => $current_olympiad->slug])
                ->with('success', 'Ваша заявка направлена на рассмотрение руководителю');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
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
