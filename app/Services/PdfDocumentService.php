<?php

namespace App\Services;

use App\Enums\Status;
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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfDocumentService implements PdfDocumentServiceInterface
{
    protected function savePdf(string $view, array $data, string $directory, User $user, string $type)
    {
        $groupId = isset($data['group']) ? $data['group']->id : null;

        if ($groupId) {
            $existingLink = OlympiadGroupDocument::where('olympiad_group_id', $groupId)
                ->whereHas('document', fn($q) => $q->where('type', $type))
                ->first();

            if ($existingLink) {
                return $existingLink->document;
            }
        }

        $storage = Storage::disk('public');
        if (!$storage->exists($directory)) {
            $storage->makeDirectory($directory);
        }

        $filename = Str::uuid()->toString() . '.pdf';
        $path = "{$directory}/{$filename}";

        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper('A4');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ]);

        $storage->put($path, $pdf->output());

        $document = Document::create([
            'user_id' => $user->id,
            'path' => $path,
            'type' => $type,
        ]);

        if ($groupId) {
            OlympiadGroupDocument::create([
                'status' => Status::PENDING_OLYMPIAD_MANAGER,
                'document_id' => $document->id,
                'olympiad_group_id' => $groupId,
            ]);
        } elseif ($user->isParticipant() && isset($data['application'])) {
            OlympiadApplicationDocument::create([
                'document_id' => $document->id,
                'olympiad_application_id' => $data['application']->id,
                'education_manager_status' => Status::PENDING_EDUCATION_MANAGER,
                'olympiad_manager_status' => Status::PENDING_OLYMPIAD_MANAGER,
            ]);
        }

        return $document;
    }

    public function generateConsentParticipant(Participant $participant, OlympiadApplication $application)
    {
        $olympiad = Olympiad::where('id', $application->olympiad_id)->first();
        $directory = "documents/participants/olympiads/{$application->olympiad->slug}/{$participant->user->login}";

        return $this->savePdf(
            'documents.participant.consent-participant',
            [
                'participant' => $participant,
                'olympiad' => $olympiad,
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
        $manager->load(['user', 'educationSchool']);
        $directory = "documents/managers/olympiads/{$olympiad->slug}/{$manager->user->login}";

        return $this->savePdf(
            'documents.education-manager.consent-education-manager',
            [
                'manager' => $manager,
                'olympiad' => $olympiad,
                'date' => now()->format('d.m.Y'),
                'group' => $group,
            ],
            $directory,
            $manager->user,
            Type::MANAGER_CONSENT
        );
    }

    public function generateEducationManagerApplication(OlympiadGroup $group)
    {
        $group->load(['olympiad', 'educationManager.user', 'educationManager.educationSchool']);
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
        $application->load(['olympiad', 'participant.user']);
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
        $group->load(['olympiad', 'educationManager.user', 'educationManager.educationSchool']);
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
