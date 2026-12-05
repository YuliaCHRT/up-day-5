<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Создание учётной записи администратора.
     * Логин: Admin26, Пароль: Demo20
     */
    public function run(): void
    {
        if (!User::where('login', 'Admin26')->exists()) {
            User::create([
                'login' => 'Admin26',
                'full_name' => 'Главный Администратор',
                'phone' => '88005553535',
                'email' => 'admin@conf.ru',
                'password' => Hash::make('Demo20'),
            ]);
        }
    }
}
