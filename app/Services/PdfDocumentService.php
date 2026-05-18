<?php

namespace App\Services;

use App\Models\Document;
use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use App\Models\Participant;
use App\Models\User;
use App\Services\Interfaces\PdfDocumentServiceInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfDocumentService implements PdfDocumentServiceInterface
{
    protected function savePdf(string $view, array $data, string $filename, string $directory, User $user, string $doc_name)
    {
        $storage = Storage::disk('public');

        if (!$storage->exists($directory)) {
            $storage->makeDirectory($directory);
        }

        $pdf = Pdf::loadView($view, $data);
        $pdf->setPaper('A4');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ]);
        $path = "{$directory}/{$filename}.pdf";
        $storage->put($path, $pdf->output());

        $document = Document::create([
            'name' => $doc_name,
            'path' => $path,
            'user_id' => $user->id,
        ]);

        if ($user->isParticipant()) {
            OlympiadApplicationDocument::create([
                'document_id' => $document->id,
                'olympiad_application_id' => $data['application']->id
            ]);
        }

        return [
            'path' => $path,
            'document' => $document
        ];
    }

    public function generateConsentParticipant(Participant $participant, Olympiad $olympiad)
    {
        $application = OlympiadApplication::where('olympiad_id', $olympiad->id)->where('participant_id', $participant->id)->first();
        return $this->savePdf('documents.participant.consent-participant', [
            'participant' => $participant,
            'olympiad' => $olympiad,
            'application' => $application,
            'date' => now()->format('d.m.Y'),
        ], "{$olympiad->slug}/{$participant->user->login}/Согласие на обработку ПД", "documents/participants/olympiads", $participant->user, 'Согласие на обработку ПД');
    }

    public function generateConsentEducationManager(EducationManager $manager, Olympiad $olympiad)
    {
        $manager->load(['user', 'school']);
        return $this->savePdf('documents.education-manager.consent-education-manager', [
            'manager' => $manager,
            'olympiad' => $olympiad,
            'date' => now()->format('d.m.Y'),
        ], "{$olympiad->slug}/{$manager->user->login}/Согласие на обработку ПД", "documents/managers/olympiads", $manager->user, 'Согласие на обработку ПД');
    }

    public function generateParticipantApplication(OlympiadApplication $application)
    {
        $application->load(['olympiad', 'participant', 'participant.user']);
        return $this->savePdf('documents.participant.application-participant', [
            'application' => $application,
        ], "{$application->olympiad->slug}/{$application->participant->user->login}/Заявка на участие", "documents/participants/olympiads", $application->participant->user, 'Заявка на участие');
    }

    public function generateEducationManagerApplication(OlympiadGroup $group)
    {
        $group->load(['olympiad', 'manager.user', 'manager.school']);
        return $this->savePdf('documents.education-manager.application-education-manager', [
            'group' => $group,
        ], "{$group->olympiad->slug}/{$group->manager->user->login}/Заявка на участие", "documents/managers/olympiads", $group->manager->user, 'Заявка на участие');
    }

    public function destroyDocumentInStorage() {
        
    }
}
