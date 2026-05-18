<?php

namespace App\Services\Interfaces;

use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadGroup;
use App\Models\Participant;

interface PdfDocumentServiceInterface
{
    public function generateConsentParticipant(Participant $participant, Olympiad $olympiad);
    public function generateConsentEducationManager(EducationManager $manager, Olympiad $olympiad);
    public function generateParticipantApplication(OlympiadApplication $application);
    public function generateEducationManagerApplication(OlympiadGroup $group);
}
