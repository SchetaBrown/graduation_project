<?php

namespace Database\Seeders;

use App\Models\ParticipantType;
use Illuminate\Database\Seeder;

class ParticipantTypeSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['name' => 'Индивидуальный', 'slug' => 'individual'],
            ['name' => 'Командный', 'slug' => 'team'],
        ])->each(fn($t) => ParticipantType::firstOrCreate(['slug' => $t['slug']], $t));
    }
}
