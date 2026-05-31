<?php

namespace App\Services;

use App\Enums\Status; // Убедись, что этот enum существует или убери, если не нужен
use App\Enums\Type;
use App\Models\Document;
use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use App\Models\OlympiadGroupDocument;
use App\Models\Participant;
use App\Models\User;
use App\Services\Interfaces\PdfDocumentServiceInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfDocumentService implements PdfDocumentServiceInterface
{
    protected function savePdf(string $view, array $data, string $directory, User $user, string $type)
    {
        $groupId = $data['group']?->id ?? null;
        $applicationId = $data['application']?->id ?? null;

        $existingDoc = null;

        if ($groupId) {
            $link = OlympiadGroupDocument::where('olympiad_group_id', $groupId)
                ->whereHas('sampleDocument', fn($q) => $q->where('type', $type))
                ->first();
            $existingDoc = $link?->sampleDocument;
        } elseif ($applicationId) {
            $link = OlympiadApplicationDocument::where('olympiad_application_id', $applicationId)
                ->whereHas('sampleDocument', fn($q) => $q->where('type', $type))
                ->first();
            $existingDoc = $link?->sampleDocument;
        }

        if ($existingDoc) {
            return $existingDoc;
        }

        $storage = Storage::disk('public');
        if (!$storage->exists($directory)) {
            $storage->makeDirectory($directory);
        }

        $filename = Str::uuid() . '.pdf';
        $path = "{$directory}/{$filename}";

        // 3. Генерация PDF
        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper('A4');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => true,
            'logOutputFile' => null,
        ]);

        $storage->put($path, $pdf->output());

        return DB::transaction(function () use ($storage, $path, $user, $type, $groupId, $applicationId) {

            $document = Document::create([
                'user_id' => $user->id,
                'path' => $path,
                'type' => $type,
            ]);

            if ($groupId) {
                // ✅ Создаем связь через sample_document_id
                OlympiadGroupDocument::create([
                    'olympiad_group_id' => $groupId,
                    'sample_document_id' => $document->id,
                    // status и прочее можно добавить сюда, если нужно по дефолту
                ]);
            } elseif ($applicationId) {
                // ✅ Создаем связь через sample_document_id
                OlympiadApplicationDocument::create([
                    'olympiad_application_id' => $applicationId,
                    'sample_document_id' => $document->id,
                ]);
            }

            return $document;
        });
    }

    public function generateConsentParticipant(Participant $participant, OlympiadApplication $application)
    {
        $application->loadMissing(['olympiad']);
        $directory = "documents/participants/olympiads/{$application->olympiad->slug}/{$participant->user->login}";

        return $this->savePdf(
            'documents.participant.consent-participant',
            [
                'participant' => $participant,
                'olympiad' => $application->olympiad,
                'application' => $application,
                'date' => now()->format('d.m.Y'),
            ],
            $directory,
            $participant->user,
            Type::PARTICIPANT_CONSENT
        );
    }

    public function generateConsentEducationManager(EducationManager $manager, Olympiad $olympiad, OlympiadGroup $group)
    {
        $manager->loadMissing(['user', 'educationSchool']);
        $directory = "documents/managers/olympiads/{$olympiad->slug}/{$manager->user->login}";

        return $this->savePdf(
            'documents.education-manager.consent-education-manager',
            [
                'manager' => $manager,
                'olympiad' => $olympiad,
                'group' => $group,
                'date' => now()->format('d.m.Y'),
            ],
            $directory,
            $manager->user,
            Type::MANAGER_CONSENT
        );
    }

    public function generateEducationManagerApplication(OlympiadGroup $group)
    {
        $group->loadMissing(['olympiad', 'educationManager.user', 'educationManager.educationSchool']);
        $directory = "documents/managers/olympiads/{$group->olympiad->slug}/{$group->educationManager->user->login}";

        return $this->savePdf(
            'documents.education-manager.application-education-manager',
            ['group' => $group],
            $directory,
            $group->educationManager->user,
            Type::MANAGER_APPLICATION
        );
    }

    public function generateParticipantApplication(OlympiadApplication $application)
    {
        $application->loadMissing(['olympiad', 'participant.user']);
        $directory = "documents/participants/olympiads/{$application->olympiad->slug}/{$application->participant->user->login}";

        return $this->savePdf(
            'documents.participant.application-participant',
            ['application' => $application],
            $directory,
            $application->participant->user,
            Type::PARTICIPANT_APPLICATION
        );
    }

    public function generateEducationManagerParticipantOrder(OlympiadGroup $group)
    {
        $group->loadMissing(['olympiad', 'educationManager.user', 'educationManager.educationSchool']);
        $directory = "documents/managers/olympiads/{$group->olympiad->slug}/{$group->educationManager->user->login}";

        return $this->savePdf(
            'documents.education-manager.participant-order',
            ['group' => $group],
            $directory,
            $group->educationManager->user,
            Type::MANAGER_PARTICIPANT_ORDER
        );
    }
}
