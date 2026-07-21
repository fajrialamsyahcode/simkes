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
     *   Admin          → admin@rsud-parepare.id        / password
     *   Petugas        → petugas@rsud-parepare.id      / password
     *   R. Jiwa        → r.jiwa@rsud-parepare.id       / password
     *   R. Kesehatan   → r.kesehatan@rsud-parepare.id  / password
     *   Lab Narkoba    → lab.narkoba@rsud-parepare.id  / password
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
                'name'      => 'Petugas Pendaftaran',
                'password'  => Hash::make('password'),
                'role'      => 'petugas',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'Petugas Admin',
            ]
        );

        // Akun R. Jiwa
        User::firstOrCreate(
            ['email' => 'r.jiwa@rsud-parepare.id'],
            [
                'name'      => 'Dokter/Staf Poli Jiwa',
                'password'  => Hash::make('password'),
                'role'      => 'r_jiwa',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'PJ Ruangan Jiwa',
            ]
        );

        // Akun R. Kesehatan
        User::firstOrCreate(
            ['email' => 'r.kesehatan@rsud-parepare.id'],
            [
                'name'      => 'Dokter/Staf MCU',
                'password'  => Hash::make('password'),
                'role'      => 'r_kesehatan',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'PJ Ruangan MCU',
            ]
        );

        // Akun Lab Narkoba
        User::firstOrCreate(
            ['email' => 'lab.narkoba@rsud-parepare.id'],
            [
                'name'      => 'Dokter/Staf Lab Narkoba',
                'password'  => Hash::make('password'),
                'role'      => 'lab_narkoba',
                'no_hp'     => null,
                'no_rm'     => null,
                'is_active' => true,
                'jabatan'   => 'PJ Lab Narkoba',
            ]
        );
    }
}
