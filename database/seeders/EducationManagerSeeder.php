<?php

namespace Database\Seeders;

use App\Models\EducationManager;
use App\Models\EducationSchool;
use App\Models\User;
use Illuminate\Database\Seeder;

class EducationManagerSeeder extends Seeder
{
    public function run(): void
    {
        $managersLogins = [
            'volkov_da',
            'morozova_ov',
            'kozlov_as',
            'lebedeva_ep',
            'novikov_mi',
            'pavlova_ad',
            'sokolov_ia',
            'fedorova_mv',
            'orlov_sn',
            'vasilieva_ea',
        ];

        $schools = EducationSchool::all();
        if ($schools->isEmpty()) {
            $this->command->warn("⚠️ Учебные заведения не найдены. Сначала запустите EducationSchoolSeeder.");
            return;
        }

        foreach ($managersLogins as $index => $login) {
            $user = User::where('login', $login)->first();
            if (!$user) {
                $this->command->warn("⚠️ Пользователь с логином '{$login}' не найден. Пропуск.");
                continue;
            }

            $school = $schools->get($index % $schools->count());

            EducationManager::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'education_school_id' => $school->id,
                    'is_verified_by_admin' => true,
                    'rejection_reason' => null,
                ]
            );
        }
    }
}
