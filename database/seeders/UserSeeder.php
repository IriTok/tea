<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Иван',
            'surname' => 'Иванов',
            'patronymic' => 'Иванович',
            'login' => 'admin',
            'email' => 'admin@tea.ru',
            'phone' => '79000000001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'image' => 'users/admin.jpg',
        ]);

        User::create([
            'name' => 'Петр',
            'surname' => 'Петров',
            'patronymic' => 'Петрович',
            'login' => 'user',
            'email' => 'user@tea.ru',
            'phone' => '79000000002',
            'password' => Hash::make('password'),
            'role' => 'user',
            'image' => 'users/user.jpg',
        ]);
    }
}