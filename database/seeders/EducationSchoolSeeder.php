<?php

namespace Database\Seeders;

use App\Models\EducationSchool;
use Illuminate\Database\Seeder;

class EducationSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $schools = [
            [
                'full_name' => 'Московский государственный технический университет им. Н.Э. Баумана',
                'short_name' => 'МГТУ им. Баумана',
                'director_full_name' => 'Кудрявцев Михаил Юрьевич',
                'inn' => '7701001234',
                'address' => '105005, г. Москва, 2-я Бауманская ул., д. 5, стр. 1',
                'email' => 'info@bmstu.ru',
                'phone' => '+74951234567',
            ],
            [
                'full_name' => 'Санкт-Петербургский политехнический университет Петра Великого',
                'short_name' => 'СПбПУ',
                'director_full_name' => 'Рудской Андрей Иванович',
                'inn' => '7802001234',
                'address' => '195251, г. Санкт-Петербург, ул. Политехническая, д. 29',
                'email' => 'info@spbstu.ru',
                'phone' => '+78121234567',
            ],
            [
                'full_name' => 'Новосибирский государственный архитектурно-строительный университет',
                'short_name' => 'НГАСУ (Сибстрин)',
                'director_full_name' => 'Лапшин Владимир Иванович',
                'inn' => '5406001234',
                'address' => '630008, г. Новосибирск, ул. Ленинградская, д. 113',
                'email' => 'info@sibstrin.ru',
                'phone' => '+73831234567',
            ],
            [
                'full_name' => 'Казанский государственный архитектурно-строительный университет',
                'short_name' => 'КГАСУ',
                'director_full_name' => 'Салахова Гузель Раисовна',
                'inn' => '1655001234',
                'address' => '420043, г. Казань, ул. Зелёная, д. 1',
                'email' => 'info@kgasu.ru',
                'phone' => '+78431234567',
            ],
        ];

        foreach ($schools as $school) {
            EducationSchool::firstOrCreate(['inn' => $school['inn']], $school);
        }
    }
}
