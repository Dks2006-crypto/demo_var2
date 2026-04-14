<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Админ
        User::create([
            'name' => 'Администратор',
            'login' => 'avto2024',
            'email' => 'admin@testdrive.ru',
            'phone' => '+7(000)-000-00-00',
            'password' => bcrypt('poehali'),
        ]);

        // Тестовый пользователь
        User::create([
            'name' => 'Иванов Иван Иванович',
            'login' => 'иванов',
            'email' => 'ivanov@mail.ru',
            'phone' => '+7(999)-123-45-67',
            'password' => bcrypt('123456'),
        ]);

        // Марки и модели
        $toyota = CarBrand::create(['name' => 'Toyota']);
        $bmw = CarBrand::create(['name' => 'BMW']);
        $mercedes = CarBrand::create(['name' => 'Mercedes-Benz']);

        CarModel::create(['brand_id' => $toyota->id, 'name' => 'Camry']);
        CarModel::create(['brand_id' => $toyota->id, 'name' => 'Corolla']);
        CarModel::create(['brand_id' => $bmw->id, 'name' => 'X5']);
        CarModel::create(['brand_id' => $bmw->id, 'name' => 'X3']);
        CarModel::create(['brand_id' => $mercedes->id, 'name' => 'E-Class']);
        CarModel::create(['brand_id' => $mercedes->id, 'name' => 'C-Class']);
    }
}
