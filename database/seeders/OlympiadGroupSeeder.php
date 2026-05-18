<?php

namespace Database\Seeders;

use App\Models\Document;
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

                $pathConsentMgr = $pdfService->generateConsentEducationManager($manager, $olympiad);

                $pathAppMgr = $pdfService->generateEducationManagerApplication($group);

                $group->update([
                    'consent_document_id' => $pathConsentMgr['document']->id,
                    'application_document_id' => $pathAppMgr['document']->id,
                ]);
            }
        }
    }
}
