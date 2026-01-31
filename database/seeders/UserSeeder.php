<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Superadmin jika belum ada (idempotent)
        User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ]
        );

        // Membuat User (Petugas Rekam Medis) jika belum ada
        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Petugas Medis',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}