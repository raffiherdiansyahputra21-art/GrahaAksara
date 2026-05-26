<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin',
                'lokasi'   => 'Jakarta',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // Petugas
        User::updateOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'name'     => 'Petugas',
                'lokasi'   => 'Jakarta',
                'email'    => 'petugas@gmail.com',
                'password' => Hash::make('petugas123'),
                'role'     => 'petugas',
            ]
        );

        // User biasa
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name'     => 'User',
                'lokasi'   => 'Jakarta',
                'email'    => 'user@gmail.com',
                'password' => Hash::make('user123'),
                'role'     => 'user',
            ]
        );
    }
}