<?php

namespace Database\Seeders;

use App\Models\EducationDirection;
use App\Models\EducationSchool;
use Illuminate\Database\Seeder;

class EducationDirectionSeeder extends Seeder
{
    public function run(): void
    {
        $directions = [
            ['name' => 'Программная инженерия', 'code' => '09.03.04'],
            ['name' => 'Прикладная информатика', 'code' => '09.03.03'],
            ['name' => 'Информационные системы и технологии', 'code' => '09.03.02'],
            ['name' => 'Компьютерная безопасность', 'code' => '10.03.01'],
            ['name' => 'Искусственный интеллект', 'code' => '09.03.05'],
            ['name' => 'Веб-разработка', 'code' => '09.03.04-WEB'],

            ['name' => 'Строительство уникальных зданий и сооружений', 'code' => '08.05.01'],
            ['name' => 'Промышленное и гражданское строительство', 'code' => '08.03.01'],
            ['name' => 'Городское строительство и хозяйство', 'code' => '08.03.02'],
            ['name' => 'Архитектура', 'code' => '07.03.01'],
            ['name' => 'Строительство тепловых и атомных электростанций', 'code' => '13.03.01'],
            ['name' => 'Экспертиза и управление недвижимостью', 'code' => '08.03.03'],
        ];

        foreach ($directions as $dir) {
            EducationDirection::firstOrCreate(['code' => $dir['code']], $dir);
        }

        $schoolDirectionsMap = [
            '7701001234' => ['09.03.04', '09.03.03', '09.03.02', '08.03.01'],
            '7802001234' => ['10.03.01', '09.03.05', '08.05.01', '07.03.01'],
            '5406001234' => ['08.03.01', '08.03.02', '08.03.03', '13.03.01'],
            '1655001234' => ['09.03.04-WEB', '09.03.04', '07.03.01', '08.03.02'],
        ];

        foreach ($schoolDirectionsMap as $inn => $directionCodes) {
            $school = EducationSchool::where('inn', $inn)->first();
            if (!$school)
                continue;

            $directionIds = EducationDirection::whereIn('code', $directionCodes)
                ->pluck('id')
                ->toArray();

            $school->directions()->syncWithoutDetaching($directionIds);
        }
    }
}
