<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        $admin = User::firstOrNew([
            'email' => 'admin@inventaris.test'
        ]);

        $admin->name = 'Admin Inventaris';
        $admin->password = Hash::make('Admin12345!');
        $admin->role = 'admin';
        $admin->save();

        // Membuat akun Petugas
        $petugas = User::firstOrNew([
            'email' => 'petugas@inventaris.test'
        ]);

        $petugas->name = 'Petugas Inventaris';
        $petugas->password = Hash::make('Petugas12345!');
        $petugas->role = 'petugas';
        $petugas->save();
    }
}
