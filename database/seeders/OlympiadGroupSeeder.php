<?php

namespace Database\Seeders;

use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadGroup;
use App\Services\PdfDocumentService;
use Illuminate\Database\Seeder;

class OlympiadGroupSeeder extends Seeder
{
    public function run(): void
    {
        $pdfService = app(PdfDocumentService::class);
        $educationManagers = EducationManager::get();
        $olympiads = Olympiad::limit(2)->get();

        foreach ($olympiads as $olympiad) {
            foreach ($educationManagers as $manager) {
                $group = OlympiadGroup::firstOrCreate([
                    'olympiad_id' => $olympiad->id,
                    'education_manager_id' => $manager->id,
                ]);

                $pdfService->generateConsentEducationManager($manager, $olympiad, $group);
                $pdfService->generateEducationManagerApplication($group);
                $pdfService->generateEducationManagerParticipantOrder($group);
            }
        }
    }
}
