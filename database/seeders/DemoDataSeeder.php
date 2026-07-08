<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Setup Akun (Pastikan ada Admin dan Petugas)
        User::firstOrCreate(
            ['email' => 'admin@rsud-parepare.id'],
            [
                'name'      => 'Admin Master',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'is_active' => true,
                'jabatan'   => 'Administrator',
            ]
        );

        User::firstOrCreate(
            ['email' => 'petugas@rsud-parepare.id'],
            [
                'name'      => 'Petugas Medis',
                'password'  => Hash::make('password'),
                'role'      => 'petugas',
                'is_active' => true,
                'jabatan'   => 'Staf Pelayanan',
            ]
        );

        // 2. Data Pendaftaran Demo
        // Pasien 1: Suket Sehat (Selesai)
        $p1 = Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00001'],
            [
                'kode_antrean'        => 'JAS-260628-001',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Budi Santoso',
                'tempat_lahir'        => 'Jakarta',
                'tanggal_lahir'       => Carbon::parse('1990-01-15'),
                'jenis_kelamin'       => 'L',
                'alamat'              => 'Jl. Merdeka No. 10',
                'kelurahan'           => 'Lumpue',
                'kecamatan'           => 'Bacukiki Barat',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'Wiraswasta',
                'no_hp'               => '081234567890',
                'jenis_layanan'       => 'sehat_jasmani',
                'keperluan'           => 'Melamar Pekerjaan',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'selesai',
                'status_bayar'        => true,
            ]
        );

        $suket1 = $p1->suketSehat()->firstOrCreate([], [
            'no_rm'            => $p1->no_rm,
            'tekanan_darah'    => '120/80',
            'tinggi_badan'     => 170,
            'berat_badan'      => 65,
            'suhu'             => 36.5,
            'nadi'             => 80,
            'status_hasil'     => 'sehat',
            'catatan'          => 'MEMENUHI SYARAT untuk Melamar Pekerjaan',
            'token_verifikasi' => \Illuminate\Support\Str::random(32),
        ]);

        // Pasien 2: Suket Rohani + Big Five (Selesai)
        $p2 = Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00002'],
            [
                'kode_antrean'        => 'ROH-260628-002',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Siti Aminah',
                'tempat_lahir'        => 'Bandung',
                'tanggal_lahir'       => Carbon::parse('1995-05-20'),
                'jenis_kelamin'       => 'P',
                'alamat'              => 'Jl. Sudirman No. 5',
                'kelurahan'           => 'Bumi Harapan',
                'kecamatan'           => 'Bacukiki',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'Guru',
                'no_hp'               => '081298765432',
                'jenis_layanan'       => 'sehat_rohani',
                'keperluan'           => 'Pemberkasan CPNS',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'selesai',
                'status_bayar'        => true,
            ]
        );

        // Simulasi Hasil Big Five
        $p2->bigFiveResult()->firstOrCreate([], [
            'openness_score'            => 42,
            'openness_avg'              => 4.2,
            'conscientiousness_score'   => 40,
            'conscientiousness_avg'     => 4.5,
            'extraversion_score'        => 30,
            'extraversion_avg'          => 3.8,
            'agreeableness_score'       => 36,
            'agreeableness_avg'         => 4.0,
            'neuroticism_score'         => 16,
            'neuroticism_avg'           => 2.1,
            'openness_level'            => 'Tinggi',
            'conscientiousness_level'   => 'Tinggi',
            'extraversion_level'        => 'Sedang',
            'agreeableness_level'       => 'Tinggi',
            'neuroticism_level'         => 'Rendah',
        ]);

        $p2->suketRohani()->firstOrCreate([], [
            'no_rm'             => $p2->no_rm,
            'psikopatologi'     => 'Dalam Batas Normal',
            'kepribadian'       => 'Cukup Baik',
            'kecerdasan'        => 'Rata-rata',
            'fungsi_eksekutif'  => 'Baik',
            'status_hasil'      => 'sehat_jiwa',
            'catatan'           => 'Kesehatan Jiwa BAIK',
            'token_verifikasi'  => \Illuminate\Support\Str::random(32),
        ]);

        // Pasien 3: Suket Narkoba Parameter 3 (Selesai)
        $p3 = Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00003'],
            [
                'kode_antrean'        => 'NAP-260628-003',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Andi Wijaya',
                'tempat_lahir'        => 'Makassar',
                'tanggal_lahir'       => Carbon::parse('1988-11-10'),
                'jenis_kelamin'       => 'L',
                'alamat'              => 'Jl. Veteran No. 22',
                'kelurahan'           => 'Ujung Bulu',
                'kecamatan'           => 'Ujung',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'Karyawan Swasta',
                'no_hp'               => '085311223344',
                'jenis_layanan'       => 'bebas_napza',
                'keperluan'           => 'Perpanjang Kontrak',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'selesai',
                'status_bayar'        => true,
            ]
        );

        $p3->suketNarkoba()->firstOrCreate([], [
            'no_rm'             => $p3->no_rm,
            'parameter'         => '3',
            'amp_met'           => 'negatif',
            'thc'               => 'negatif',
            'mop_opi'           => 'negatif',
            'status_hasil'      => 'bebas_napza',
            'catatan'           => 'TIDAK DITEMUKAN tanda-tanda pemakaian Narkoba',
            'token_verifikasi'  => \Illuminate\Support\Str::random(32),
        ]);

        // Pasien 4: Suket Narkoba Parameter 6 (Selesai)
        $p4 = Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00004'],
            [
                'kode_antrean'        => 'NAP-260628-004',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Dewi Lestari',
                'tempat_lahir'        => 'Surabaya',
                'tanggal_lahir'       => Carbon::parse('2000-02-14'),
                'jenis_kelamin'       => 'P',
                'alamat'              => 'Jl. Pahlawan No. 9',
                'kelurahan'           => 'Lakessi',
                'kecamatan'           => 'Soreang',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'Mahasiswa',
                'no_hp'               => '081223344556',
                'jenis_layanan'       => 'bebas_napza',
                'keperluan'           => 'Syarat Masuk Kampus',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'selesai',
                'status_bayar'        => true,
            ]
        );

        $p4->suketNarkoba()->firstOrCreate([], [
            'no_rm'             => $p4->no_rm,
            'parameter'         => '6',
            'amp_met'           => 'negatif',
            'thc'               => 'negatif',
            'mop_opi'           => 'negatif',
            'bzo'               => 'negatif',
            'coc'               => 'negatif',
            'bar_mdma'          => 'negatif',
            'status_hasil'      => 'bebas_napza',
            'catatan'           => 'TIDAK DITEMUKAN tanda-tanda pemakaian Narkoba',
            'token_verifikasi'  => \Illuminate\Support\Str::random(32),
        ]);

        // Pasien 5: Status Menunggu (Belum Diperiksa/Belum diverifikasi)
        Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00005'],
            [
                'kode_antrean'        => 'JAS-260628-005',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Rina Kusuma',
                'tempat_lahir'        => 'Pinrang',
                'tanggal_lahir'       => Carbon::parse('1998-08-08'),
                'jenis_kelamin'       => 'P',
                'alamat'              => 'Jl. Lasinrang No. 12',
                'kelurahan'           => 'Watang Soreang',
                'kecamatan'           => 'Soreang',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'Pelajar',
                'no_hp'               => '082345678901',
                'jenis_layanan'       => 'sehat_jasmani',
                'keperluan'           => 'Pendaftaran Sekolah',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'menunggu',
                'status_bayar'        => false, // Belum bayar
            ]
        );

        // Pasien 6: Status Diperiksa (Sedang di Lab/Poli)
        Pendaftaran::firstOrCreate(
            ['no_rm' => 'RM-20260628-00006'],
            [
                'kode_antrean'        => 'NAP-260628-006',
                'token_pendaftaran'   => \Illuminate\Support\Str::random(32),
                'nama_lengkap'        => 'Fajar Setiawan',
                'tempat_lahir'        => 'Sidrap',
                'tanggal_lahir'       => Carbon::parse('1992-12-12'),
                'jenis_kelamin'       => 'L',
                'alamat'              => 'Jl. Kangguru No. 3',
                'kelurahan'           => 'Lapadde',
                'kecamatan'           => 'Ujung',
                'kabupaten_kota'      => 'Parepare',
                'pekerjaan'           => 'PNS',
                'no_hp'               => '085233445566',
                'jenis_layanan'       => 'bebas_napza',
                'keperluan'           => 'Syarat Kenaikan Pangkat',
                'tanggal_pemeriksaan' => Carbon::today(),
                'status'              => 'diperiksa',
                'status_bayar'        => true, // Sudah bayar, tinggal input lab
            ]
        );
    }
}
