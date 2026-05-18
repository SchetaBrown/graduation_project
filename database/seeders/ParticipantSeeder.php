<?php

namespace Database\Seeders;

use App\Models\EducationDirection;
use App\Models\EducationSchool;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Seeder;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $participantsData = [
            ['login' => 'ivanov_ii', 'course' => 3, 'birth_date' => '2003-05-15'],
            ['login' => 'petrov_ps', 'course' => 2, 'birth_date' => '2004-08-22'],
            ['login' => 'sidorov_ad', 'course' => 4, 'birth_date' => '2002-12-03'],
            ['login' => 'kuznetsova_ma', 'course' => 1, 'birth_date' => '2005-03-18'],
            ['login' => 'smirnova_ep', 'course' => 3, 'birth_date' => '2003-11-30'],
        ];

        $schools = EducationSchool::all();
        $directions = EducationDirection::all();

        foreach ($participantsData as $data) {
            $user = User::where('login', $data['login'])->first();
            if (!$user)
                continue;

            Participant::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'course' => $data['course'],
                    'birth_date' => $data['birth_date'],
                    'education_school_id' => $schools->random()->id,
                    'education_direction_id' => $directions->random()->id,
                ]
            );
        }
    }
}
