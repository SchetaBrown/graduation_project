<?php

namespace Database\Seeders;

use App\Models\OlympiadDirection;
use Illuminate\Database\Seeder;

class OlympiadDirectionSeeder extends Seeder
{
    public function run(): void
    {
        $directions = [
            ['name' => 'Программирование и разработка ПО', 'slug' => 'programming'],
            ['name' => 'Алгоритмы и анализ данных', 'slug' => 'algorithms'],
            ['name' => 'Кибербезопасность', 'slug' => 'cybersec'],
            ['name' => 'Веб- и мобильная разработка', 'slug' => 'web-dev'],
            ['name' => 'Математическое моделирование', 'slug' => 'math-modeling'],

            ['name' => 'Строительство и инженерные системы', 'slug' => 'construction'],
            ['name' => 'Архитектура и градостроительство', 'slug' => 'architecture'],

            ['name' => 'Промышленная инженерия и автоматизация', 'slug' => 'industrial'],
            ['name' => 'Материаловедение и нанотехнологии', 'slug' => 'materials'],
            ['name' => 'Физика и энергетика', 'slug' => 'physics-eng'],
        ];

        foreach ($directions as $dir) {
            OlympiadDirection::firstOrCreate(['slug' => $dir['slug']], $dir);
        }
    }
}
