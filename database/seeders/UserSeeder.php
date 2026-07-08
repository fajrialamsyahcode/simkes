<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Buat akun default admin dan petugas.
     *
     * Login:
     *   Admin   → admin@rsud-parepare.id   / password
     *   Petugas → petugas@rsud-parepare.id / password
     *
     * ⚠️ Ganti password segera setelah login pertama!
     */
    public function run(): void
    {
        // Akun Administrator
        User::firstOrCreate(
            ['email' => 'admin@rsud-parepare.id'],
            [
                'name'      => 'Administrator SIMKES',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'Admin Master',
            ]
        );

        // Akun Petugas
        User::firstOrCreate(
            ['email' => 'petugas@rsud-parepare.id'],
            [
                'name'      => 'Petugas Laboratorium',
                'password'  => Hash::make('password'),
                'role'      => 'petugas',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'Petugas Lab',
            ]
        );
    }
}
