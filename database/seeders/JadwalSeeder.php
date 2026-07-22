<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $adminId = $admin ? $admin->id : 1;

        // Ambil dokter per layanan
        $dokterJasmani = User::where('is_active', true)
            ->whereJsonContains('penugasan_dokter', 'sehat_jasmani')
            ->pluck('name')
            ->toArray();

        $dokterJiwa = User::where('is_active', true)
            ->whereJsonContains('penugasan_dokter', 'sehat_jiwa')
            ->pluck('name')
            ->toArray();

        $dokterNapza = User::where('is_active', true)
            ->whereJsonContains('penugasan_dokter', 'bebas_napza')
            ->pluck('name')
            ->toArray();

        // Fallback jika array kosong
        if (empty($dokterJasmani)) $dokterJasmani = ['dr. H. Aswar Muhiddin, M.Kes', 'dr. Hj. Reny Anggraeny Sari, M.Kes'];
        if (empty($dokterJiwa)) $dokterJiwa = ['dr. Rahmi Batara, Sp.Kj', 'dr.Arman, Sp. KJ'];
        if (empty($dokterNapza)) $dokterNapza = ['dr. Pratia Paramita Umar Wahyu, Sp.PK', 'dr.Arie Yanti,M.Kes,Sp.PK'];

        $layananList = [
            [
                'jenis' => 'sehat_jasmani',
                'dokters' => $dokterJasmani,
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
                'kuota' => 20,
                'harga' => 150000,
                'ket' => 'Sesi Pagi Tes Kesehatan Jasmani'
            ],
            [
                'jenis' => 'sehat_jiwa',
                'dokters' => $dokterJiwa,
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '13:00:00',
                'kuota' => 15,
                'harga' => 250000,
                'ket' => 'Pemeriksaan Kesehatan Jiwa'
            ],
            [
                'jenis' => 'bebas_napza',
                'dokters' => $dokterNapza,
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '14:00:00',
                'kuota' => 25,
                'harga' => 200000,
                'ket' => 'Pemeriksaan Bebas NAPZA'
            ],
        ];

        // Buat jadwal untuk 7 hari ke depan mulai besok
        for ($i = 1; $i <= 7; $i++) {
            $tanggal = Carbon::now()->addDays($i)->format('Y-m-d');

            foreach ($layananList as $item) {
                // Pilih dokter acak dari daftar dokter penugasan
                $namaDokter = $item['dokters'][array_rand($item['dokters'])];

                Jadwal::create([
                    'jenis_layanan' => $item['jenis'],
                    'tanggal'       => $tanggal,
                    'jam_mulai'     => $item['jam_mulai'],
                    'jam_selesai'   => $item['jam_selesai'],
                    'kuota'         => $item['kuota'],
                    'status'        => 'tersedia',
                    'keterangan'    => $item['ket'],
                    'nama_dokter'   => $namaDokter,
                    'harga'         => $item['harga'],
                    'created_by'    => $adminId,
                ]);
            }
        }
    }
}
