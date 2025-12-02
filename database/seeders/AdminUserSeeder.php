<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Sekolah Musik',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => null,
                'status' => 'Aktif',
            ]
        );

        // contoh user instruktur & siswa (opsional)
        User::updateOrCreate(
            ['email' => 'instruktur1@example.com'],
            [
                'name' => 'Instruktur 1',
                'password' => Hash::make('password123'),
                'role' => 'instruktur',
                'status' => 'Aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa1@example.com'],
            [
                'name' => 'Siswa 1',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'status' => 'Aktif',
            ]
        );
    }
}
