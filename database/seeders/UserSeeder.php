<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'qina@gmail.com'], // Cek berdasarkan email
            [
                'name' => 'Admin Qina',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}