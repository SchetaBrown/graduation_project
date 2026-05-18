<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ParticipantTypeSeeder::class,
            OlympiadDirectionSeeder::class,
        ]);

        $this->call([
            EducationSchoolSeeder::class,
            EducationDirectionSeeder::class,
            UserSeeder::class,
            ParticipantSeeder::class,
            EducationManagerSeeder::class,
            OlympiadSeeder::class,
            OlympiadNewSeeder::class,
            OlympiadGroupSeeder::class,
        ]);
    }
}
