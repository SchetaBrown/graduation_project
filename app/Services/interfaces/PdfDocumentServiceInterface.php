<?php

namespace App\Services\Interfaces;

use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadGroup;
use App\Models\Participant;

interface PdfDocumentServiceInterface
{
    public function generateConsentParticipant(Participant $participant, OlympiadApplication $application);
    public function generateConsentEducationManager(EducationManager $manager, Olympiad $olympiad, OlympiadGroup $group);
    public function generateParticipantApplication(OlympiadApplication $application);
    public function generateEducationManagerApplication(OlympiadGroup $group);
}
