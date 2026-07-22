<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Peserta\PendaftaranController;
use App\Http\Controllers\Admin\QrPendaftaranController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\DokumenHasilController;
use App\Http\Controllers\Admin\HasilKesehatanController;
use App\Http\Controllers\Admin\HasilRohaniController;
use App\Http\Controllers\Admin\HasilNarkobaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// ─── Halaman Awal ──────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Otentikasi (Admin & Petugas) ─────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Pendaftaran Kiosk (Dihapus, diganti login peserta) ───────────────────

// ─── Verifikasi Surat (Publik, tanpa login) ───────────────────────────────
// Route verifikasi akan dibuat di Tahap 4
Route::get('/verifikasi/surat/{token}', function ($token) {
    // Cari suket yang memiliki token_verifikasi ini dari berbagai model
    $suket = \App\Models\SuketSehat::where('token_verifikasi', $token)->first() ??
        \App\Models\SuketRohani::where('token_verifikasi', $token)->first() ??
        \App\Models\SuketNarkoba::where('token_verifikasi', $token)->first();

    if (!$suket) {
        return view('publik.verifikasi', ['valid' => false]);
    }

    $pendaftaran = $suket->pendaftaran;

    // Samarkan nama untuk keamanan privasi (misal: "Ahmad Dani" -> "Ahm** D***")
    $words = explode(' ', $pendaftaran->nama_lengkap);
    $maskedName = collect($words)->map(function ($word) {
        return strlen($word) > 3 ? substr($word, 0, 3) . str_repeat('*', strlen($word) - 3) : $word;
    })->implode(' ');

    return view('publik.verifikasi', [
        'valid' => true,
        'pendaftaran' => $pendaftaran,
        'suket' => $suket,
        'maskedName' => $maskedName,
    ]);
})->name('surat.verifikasi');

// ─── Portal Peserta (Tanpa Login) ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [\App\Http\Controllers\Peserta\PortalController::class, 'registerForm'])->name('peserta.register');
    Route::post('/register', [\App\Http\Controllers\Peserta\PortalController::class, 'register'])->name('peserta.register.post');
});

// ─── Dashboard Peserta (Dengan Login) ──────────────────────────────────────
Route::middleware(['auth', 'peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Peserta\PortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/upload-bukti', [\App\Http\Controllers\Peserta\PortalController::class, 'uploadBukti'])->name('upload-bukti');
    Route::get('/download-hasil', [\App\Http\Controllers\Peserta\PortalController::class, 'downloadHasil'])->name('download-hasil');

    // Alur Pendaftaran Baru (Pilih Layanan -> Biodata -> Jadwal -> Konfirmasi)
    Route::get('/pendaftaran', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'pilihLayanan'])->name('daftar.layanan');
    Route::get('/pendaftaran/biodata', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'formBiodata'])->name('daftar.biodata');
    Route::post('/pendaftaran/biodata', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'simpanBiodata'])->name('daftar.biodata.post');
    Route::get('/pendaftaran/jadwal', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'pilihJadwal'])->name('daftar.jadwal');
    Route::post('/pendaftaran/jadwal', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'simpanJadwal'])->name('daftar.jadwal.post');
    Route::get('/pendaftaran/pembayaran/{pendaftaran}', [\App\Http\Controllers\Peserta\PendaftaranController::class, 'pembayaran'])->name('daftar.pembayaran');

    // Rute Psikotes
    Route::get('/psikotes/{pendaftaran}', [\App\Http\Controllers\Peserta\PsikotesController::class, 'index'])->name('psikotes.form');
    Route::post('/psikotes/{pendaftaran}', [\App\Http\Controllers\Peserta\PsikotesController::class, 'store'])->name('psikotes.store');
    Route::get('/psikotes/{pendaftaran}/hasil', [\App\Http\Controllers\Peserta\PsikotesController::class, 'hasil'])->name('psikotes.hasil');
});

// ─── Routing Admin & Petugas ───────────────────────────────────────
Route::middleware(['auth', 'petugas'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Buat QR Sesi Pendaftaran (Kiosk)
    Route::get('/qr-pendaftaran', [QrPendaftaranController::class, 'index'])->name('qr.index');
    Route::post('/qr-pendaftaran', [QrPendaftaranController::class, 'generate'])->name('qr.generate');
    Route::get('/qr-pendaftaran/{pendaftaran}', [QrPendaftaranController::class, 'show'])->name('qr.show');

    // Tahap 3: Modul Pendaftaran & Layanan
    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran/{pendaftaran}/verifikasi-bayar', [AdminPendaftaranController::class, 'verifikasiBayar'])->name('pendaftaran.bayar');
    Route::post('/pendaftaran/{pendaftaran}/dokumen-hasil', [DokumenHasilController::class, 'upload'])->name('dokumen.upload');
    Route::get('/pendaftaran/{pendaftaran}/dokumen-hasil/lihat', [DokumenHasilController::class, 'show'])->name('dokumen.show');
    Route::get('/pendaftaran/{pendaftaran}/dokumen-hasil/download', [DokumenHasilController::class, 'download'])->name('dokumen.download');
    Route::post('/pendaftaran/{pendaftaran}/dokumen-hasil/generate-pdf', [DokumenHasilController::class, 'generatePdf'])->name('dokumen.generate-pdf');

    // Kesehatan Jasmani
    Route::get('/kesehatan', [HasilKesehatanController::class, 'index'])->name('kesehatan.index');
    Route::get('/kesehatan/{pendaftaran}/input', [HasilKesehatanController::class, 'create'])->name('kesehatan.create');
    Route::post('/kesehatan/{pendaftaran}', [HasilKesehatanController::class, 'store'])->name('kesehatan.store');

    // Kesehatan Rohani
    Route::get('/rohani', [HasilRohaniController::class, 'index'])->name('rohani.index');

    // Manajemen Jadwal (Ruangan Kesehatan & Lab Narkoba)
    Route::get('/jadwal', [\App\Http\Controllers\Ruangan\JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [\App\Http\Controllers\Ruangan\JadwalController::class, 'store'])->name('jadwal.store');
    Route::post('/jadwal/{jadwal}/toggle', [\App\Http\Controllers\Ruangan\JadwalController::class, 'toggleStatus'])->name('jadwal.toggle');
    Route::delete('/jadwal/{jadwal}', [\App\Http\Controllers\Ruangan\JadwalController::class, 'destroy'])->name('jadwal.destroy');
    Route::get('/rohani/{pendaftaran}/input', [HasilRohaniController::class, 'create'])->name('rohani.create');
    Route::post('/rohani/{pendaftaran}', [HasilRohaniController::class, 'store'])->name('rohani.store');

    // Bebas Narkoba
    Route::get('/narkoba', [HasilNarkobaController::class, 'index'])->name('narkoba.index');
    Route::get('/narkoba/{pendaftaran}/input', [HasilNarkobaController::class, 'create'])->name('narkoba.create');
    Route::post('/narkoba/{pendaftaran}', [HasilNarkobaController::class, 'store'])->name('narkoba.store');
    Route::get('/psikotest', [App\Http\Controllers\Admin\HasilPsikotesController::class, 'index'])->name('psikotest.index');
    Route::get('/psikotest/{id}', [App\Http\Controllers\Admin\HasilPsikotesController::class, 'show'])->name('psikotest.show');

    Route::resource('psikotes-soal', \App\Http\Controllers\Admin\BigFiveQuestionController::class)->except(['create', 'show', 'edit'])->middleware('admin');
    Route::resource('users', UserController::class)->middleware('admin');

    // Laporan & Pengaturan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    Route::get('/laporan/{pendaftaran}', [LaporanController::class, 'show'])->name('laporan.show');

    // Pengaturan Pembayaran (QRIS & Transfer)
    Route::get('/pembayaran-info', [\App\Http\Controllers\Admin\PembayaranInfoController::class, 'index'])->name('pembayaran-info.index');
    Route::post('/pembayaran-info', [\App\Http\Controllers\Admin\PembayaranInfoController::class, 'store'])->name('pembayaran-info.store');

    // Kehadiran Peserta
    Route::post('/pendaftaran/{pendaftaran}/tidak-hadir', [\App\Http\Controllers\Admin\PendaftaranController::class, 'tandaiTidakHadir'])->name('pendaftaran.tidak-hadir');
    Route::post('/pendaftaran/{pendaftaran}/hadir', [\App\Http\Controllers\Admin\PendaftaranController::class, 'tandaiHadir'])->name('pendaftaran.hadir');
});
