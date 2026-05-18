<?php

namespace Database\Seeders;

use App\Models\Olympiad;
use App\Models\OlympiadDirection;
use App\Models\ParticipantType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OlympiadSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $directions = OlympiadDirection::all()->keyBy('slug');
        $types = ParticipantType::all()->keyBy('slug');

        $olympiads = [
            [
                'name' => 'Алгоритмы и структуры данных 2026',
                'slug' => 'algorithms-2026',
                'description' => 'Классическая олимпиада по сортировкам, графам и динамическому программированию.',
                'direction_slug' => 'algorithms',
                'status' => 'register_open',
                'reg_start' => $now->copy()->subDays(10),
                'reg_end' => $now->copy()->addDays(7),
                'start_date' => $now->copy()->addDays(15),
                'end_date' => $now->copy()->addDays(16),
                'in_limit' => 120,
                'out_limit' => 30,
                'types' => ['individual', 'team'],
            ],
            [
                'name' => 'Веб-хакатон: Frontend + Backend',
                'slug' => 'web-hack-2026',
                'description' => 'Разработка полноценного SPA с интеграцией внешних API за 24 часа.',
                'direction_slug' => 'web-dev',
                'status' => 'register_open',
                'reg_start' => $now->copy()->subDays(5),
                'reg_end' => $now->copy()->addDays(10),
                'start_date' => $now->copy()->addDays(20),
                'end_date' => $now->copy()->addDays(22),
                'in_limit' => 80,
                'out_limit' => 20,
                'types' => ['team'],
            ],
            [
                'name' => 'CTF Cup: Кибербезопасность',
                'slug' => 'cybersec-cup-2026',
                'description' => 'Capture The Flag: криптография, реверс, веб-эксплуатация, форензика.',
                'direction_slug' => 'cybersec',
                'status' => 'register_open',
                'reg_start' => $now->copy()->subDays(14),
                'reg_end' => $now->copy()->addDays(3),
                'start_date' => $now->copy()->addDays(12),
                'end_date' => $now->copy()->addDays(13),
                'in_limit' => 150,
                'out_limit' => 40,
                'types' => ['team'],
            ],
            [
                'name' => 'Математическое моделирование процессов',
                'slug' => 'math-model-2026',
                'description' => 'Построение и оптимизация моделей физических и экономических систем.',
                'direction_slug' => 'math-modeling',
                'status' => 'register_open',
                'reg_start' => $now->copy()->subDays(7),
                'reg_end' => $now->copy()->addDays(14),
                'start_date' => $now->copy()->addDays(25),
                'end_date' => $now->copy()->addDays(26),
                'in_limit' => 60,
                'out_limit' => 15,
                'types' => ['individual'],
            ],
            [
                'name' => 'Архитектурное проектирование жилых комплексов',
                'slug' => 'arch-proj-2026',
                'description' => 'Конкурс проектов с применением BIM и экологических стандартов.',
                'direction_slug' => 'architecture',
                'status' => 'register_closed',
                'reg_start' => $now->copy()->subMonths(2),
                'reg_end' => $now->copy()->subDays(3),
                'start_date' => $now->copy()->addDays(2),
                'end_date' => $now->copy()->addDays(3),
                'in_limit' => 50,
                'out_limit' => 10,
                'types' => ['individual'],
            ],
            [
                'name' => 'Инженерные системы зданий',
                'slug' => 'civil-eng-2026',
                'description' => 'Расчёт ОВиК, электроснабжения и водоснабжения многоэтажных зданий.',
                'direction_slug' => 'construction',
                'status' => 'register_closed',
                'reg_start' => $now->copy()->subMonths(1),
                'reg_end' => $now->copy()->subDays(5),
                'start_date' => $now->copy()->addDays(4),
                'end_date' => $now->copy()->addDays(5),
                'in_limit' => 70,
                'out_limit' => 20,
                'types' => ['team'],
            ],
            [
                'name' => 'Автоматизация промышленных линий',
                'slug' => 'industrial-auto-2026',
                'description' => 'Программирование ПЛК, проектирование SCADA и роботизированных ячеек.',
                'direction_slug' => 'industrial',
                'status' => 'register_closed',
                'reg_start' => $now->copy()->subDays(30),
                'reg_end' => $now->copy()->subDays(7),
                'start_date' => $now->copy()->addDays(5),
                'end_date' => $now->copy()->addDays(6),
                'in_limit' => 45,
                'out_limit' => 12,
                'types' => ['team'],
            ],
            [
                'name' => 'Энергетика и возобновляемые источники',
                'slug' => 'energy-tech-2026',
                'description' => 'Расчёт КПД, проектирование микрогенерации и интеграция в сеть.',
                'direction_slug' => 'physics-eng',
                'status' => 'register_closed',
                'reg_start' => $now->copy()->subDays(20),
                'reg_end' => $now->copy()->subDays(4),
                'start_date' => $now->copy()->addDays(8),
                'end_date' => $now->copy()->addDays(9),
                'in_limit' => 55,
                'out_limit' => 15,
                'types' => ['individual'],
            ],
            [
                'name' => 'Наноматериалы и композиты будущего',
                'slug' => 'nano-mat-2026',
                'description' => 'Синтез, характеризация и применение новых материалов в промышленности.',
                'direction_slug' => 'materials',
                'status' => 'will_be_available',
                'reg_start' => $now->copy()->addDays(15),
                'reg_end' => $now->copy()->addDays(25),
                'start_date' => $now->copy()->addDays(35),
                'end_date' => $now->copy()->addDays(36),
                'in_limit' => 40,
                'out_limit' => 10,
                'types' => ['individual', 'team'],
            ],
            [
                'name' => 'High-Load Programming Challenge',
                'slug' => 'prog-engine-2026',
                'description' => 'Оптимизация памяти, многопоточность и асинхронность в высоконагруженных системах.',
                'direction_slug' => 'programming',
                'status' => 'will_be_available',
                'reg_start' => $now->copy()->addDays(10),
                'reg_end' => $now->copy()->addDays(30),
                'start_date' => $now->copy()->addDays(40),
                'end_date' => $now->copy()->addDays(41),
                'in_limit' => 90,
                'out_limit' => 25,
                'types' => ['individual'],
            ],
            [
                'name' => 'Урбанистика и smart-city решения',
                'slug' => 'urban-design-2026',
                'description' => 'Проектирование транспортной инфраструктуры и цифровых двойников районов.',
                'direction_slug' => 'architecture',
                'status' => 'will_be_available',
                'reg_start' => $now->copy()->addDays(20),
                'reg_end' => $now->copy()->addDays(35),
                'start_date' => $now->copy()->addDays(45),
                'end_date' => $now->copy()->addDays(46),
                'in_limit' => 60,
                'out_limit' => 15,
                'types' => ['team'],
            ],
            [
                'name' => 'Data Science: прогнозирование и ML',
                'slug' => 'data-science-2026',
                'description' => 'Построение моделей на реальных датасетах. Kaggle-формат.',
                'direction_slug' => 'algorithms',
                'status' => 'will_be_available',
                'reg_start' => $now->copy()->addDays(12),
                'reg_end' => $now->copy()->addDays(28),
                'start_date' => $now->copy()->addDays(38),
                'end_date' => $now->copy()->addDays(39),
                'in_limit' => 100,
                'out_limit' => 30,
                'types' => ['individual', 'team'],
            ],
            [
                'name' => 'Алгоритмы 2025',
                'slug' => 'algorithms-2025',
                'description' => 'Архив. Доступны только результаты и разборы задач.',
                'direction_slug' => 'algorithms',
                'status' => 'completed',
                'reg_start' => $now->copy()->subMonths(6),
                'reg_end' => $now->copy()->subMonths(5),
                'start_date' => $now->copy()->subMonths(4),
                'end_date' => $now->copy()->subMonths(4)->addDays(1),
                'in_limit' => 120,
                'out_limit' => 30,
                'types' => ['individual', 'team'],
            ],
            [
                'name' => 'Строительные технологии 2025',
                'slug' => 'construction-tech-2025',
                'description' => 'Архив. Результаты и отчёты жюри.',
                'direction_slug' => 'construction',
                'status' => 'completed',
                'reg_start' => $now->copy()->subMonths(5),
                'reg_end' => $now->copy()->subMonths(4),
                'start_date' => $now->copy()->subMonths(3),
                'end_date' => $now->copy()->subMonths(3)->addDays(1),
                'in_limit' => 80,
                'out_limit' => 20,
                'types' => ['team'],
            ],
            [
                'name' => 'Материаловедение 2025',
                'slug' => 'materials-2025',
                'description' => 'Архив. Публикация сборников работ и протоколы испытаний.',
                'direction_slug' => 'materials',
                'status' => 'completed',
                'reg_start' => $now->copy()->subMonths(7),
                'reg_end' => $now->copy()->subMonths(6),
                'start_date' => $now->copy()->subMonths(5),
                'end_date' => $now->copy()->subMonths(5)->addDays(1),
                'in_limit' => 50,
                'out_limit' => 15,
                'types' => ['individual'],
            ],
        ];

        foreach ($olympiads as $data) {
            $direction = $directions->get($data['direction_slug']);
            if (!$direction) {
                $this->command->warn("⚠️ Направление '{$data['direction_slug']}' не найдено. Пропуск: {$data['name']}");
                continue;
            }

            $olympiad = Olympiad::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'status' => $data['status'],
                    'in_contest_limit' => $data['in_limit'],
                    'out_contest_limit' => $data['out_limit'],
                    'reg_start' => $data['reg_start'],
                    'reg_end' => $data['reg_end'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'olympiad_direction_id' => $direction->id,
                ]
            );

            $typeIds = collect($data['types'])
                ->map(fn($slug) => $types->get($slug)?->id)
                ->filter()
                ->toArray();

            $olympiad->participantTypes()->syncWithoutDetaching($typeIds);
        }
    }
}
