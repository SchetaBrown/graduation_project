<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    private function createUser(string $surname, string $name, string $patronymic, string $login, string $email, string $phone, string $roleSlug): User
    {
        $role = Role::where('slug', $roleSlug)->firstOrFail();

        return User::firstOrCreate(
            ['email' => $email],
            [
                'surname' => $surname,
                'name' => $name,
                'patronymic' => $patronymic,
                'login' => $login,
                'phone' => $phone,
                'password' => Hash::make('password123'),
                'role_id' => $role->id,
                'email_verified_at' => now(),
            ]
        );
    }

    private array $participants = [
        ['Иванов', 'Иван', 'Иванович', 'ivanov_ii', 'ivanov@gmail.com', '+79001112233'],
        ['Петров', 'Пётр', 'Сергеевич', 'petrov_ps', 'petrov@gmail.com', '+79001112234'],
        ['Сидоров', 'Алексей', 'Дмитриевич', 'sidorov_ad', 'sidorov@gmail.com', '+79001112235'],
        ['Кузнецова', 'Мария', 'Андреевна', 'kuznetsova_ma', 'kuznetsova@gmail.com', '+79001112236',],
        ['Смирнова', 'Екатерина', 'Павловна', 'smirnova_ep', 'smirnova@gmail.com', '+79001112237',],
    ];

    private array $education_managers = [
        ['Волков', 'Дмитрий', 'Александрович', 'volkov_da', 'volkov@gmail.com', '+79001112238'],
        ['Морозова', 'Ольга', 'Викторовна', 'morozova_ov', 'morozova@gmail.com', '+79001112239'],
        ['Козлов', 'Андрей', 'Сергеевич', 'kozlov_as', 'kozlov.as@gmail.com', '+79001112250'],
        ['Лебедева', 'Екатерина', 'Павловна', 'lebedeva_ep', 'lebedeva.ep@gmail.com', '+79001112251'],
        ['Новиков', 'Михаил', 'Игоревич', 'novikov_mi', 'novikov.mi@gmail.com', '+79001112252'],
        ['Павлова', 'Анна', 'Дмитриевна', 'pavlova_ad', 'pavlova.ad@gmail.com', '+79001112253'],
        ['Соколов', 'Иван', 'Алексеевич', 'sokolov_ia', 'sokolov.ia@gmail.com', '+79001112254'],
        ['Федорова', 'Мария', 'Владимировна', 'fedorova_mv', 'fedorova.mv@gmail.com', '+79001112255'],
        ['Орлов', 'Сергей', 'Николаевич', 'orlov_sn', 'orlov.sn@gmail.com', '+79001112256'],
        ['Васильева', 'Елена', 'Андреевна', 'vasilieva_ea', 'vasilieva.ea@gmail.com', '+79001112257'],
    ];

    private array $accompanyings = [
        ['Новиков', 'Андрей', 'Игоревич', 'novikov_ai', 'novikov@gmail.com', '+79001112240'],
        ['Лебедева', 'Анна', 'Михайловна', 'lebedeva_am', 'lebedeva@gmail.com', '+79001112241'],
    ];

    private array $olympiad_managers = [
        ['Соколов', 'Максим', 'Евгеньевич', 'sokolov_me', 'sokolov@gmail.com', '+79001112242'],
        ['Попова', 'Елена', 'Сергеевна', 'popova_es', 'popova@gmail.com', '+79001112243'],
    ];

    private array $admins = [
        ['Админов', 'Системный', 'Тестович', 'admin_test', 'admin1@gmail.com', '+79001112244',],
        ['Админова', 'Главная', 'Серверовна', 'admin_main', 'admin2@gmail.com', '+79001112245'],
    ];

    public function run(): void
    {
        foreach ($this->participants as [$surname, $name, $patronymic, $login, $email, $phone]) {
            $this->createUser($surname, $name, $patronymic, $login, $email, $phone, 'participant');
        }

        foreach ($this->education_managers as [$surname, $name, $patronymic, $login, $email, $phone]) {
            $this->createUser($surname, $name, $patronymic, $login, $email, $phone, 'education_manager');
        }

        foreach ($this->accompanyings as [$surname, $name, $patronymic, $login, $email, $phone]) {
            $this->createUser($surname, $name, $patronymic, $login, $email, $phone, 'accompanying');
        }

        foreach ($this->olympiad_managers as [$surname, $name, $patronymic, $login, $email, $phone]) {
            $this->createUser($surname, $name, $patronymic, $login, $email, $phone, 'olympiad_manager');
        }

        foreach ($this->admins as [$surname, $name, $patronymic, $login, $email, $phone]) {
            $this->createUser($surname, $name, $patronymic, $login, $email, $phone, 'admin');
        }
    }
}
