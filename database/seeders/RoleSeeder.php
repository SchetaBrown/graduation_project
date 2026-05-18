<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['name' => 'Участник', 'slug' => 'participant'],
            ['name' => 'Руководитель УЗ', 'slug' => 'education_manager'],
            ['name' => 'Сопровождающий', 'slug' => 'accompanying'],
            ['name' => 'Ответственный за олимпиаду', 'slug' => 'olympiad_manager'],
            ['name' => 'Администратор', 'slug' => 'admin'],
        ])->each(fn($r) => Role::firstOrCreate(['slug' => $r['slug']], $r));
    }
}
