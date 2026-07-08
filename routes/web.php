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

// ─── Pendaftaran Kiosk (Pasien Scan QR) ────────────────────────────────────
Route::get('/form/{token}', [PendaftaranController::class, 'form'])->name('pendaftaran.form');
Route::post('/form/{token}', [PendaftaranController::class, 'simpan'])->name('pendaftaran.simpan');
Route::get('/sukses/{kode_antrean}', [PendaftaranController::class, 'sukses'])->name('pendaftaran.sukses');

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

// ─── Portal Peserta ────────────────────────────────────────────────────────
Route::get('/portal', [\App\Http\Controllers\Peserta\PortalController::class, 'loginForm'])->name('peserta.login');
Route::post('/portal', [\App\Http\Controllers\Peserta\PortalController::class, 'authenticate'])->name('peserta.authenticate');

Route::get('/dashboard', [\App\Http\Controllers\Peserta\PortalController::class, 'dashboard'])->name('peserta.dashboard');
Route::post('/dashboard/upload-bukti', [\App\Http\Controllers\Peserta\PortalController::class, 'uploadBukti'])->name('peserta.upload-bukti');
Route::get('/dashboard/download-hasil', [\App\Http\Controllers\Peserta\PortalController::class, 'downloadHasil'])->name('peserta.download-hasil');

// Rute Psikotes
Route::get('/psikotes', [App\Http\Controllers\Peserta\PsikotesController::class, 'index'])->name('peserta.psikotes.form');
Route::post('/psikotes', [App\Http\Controllers\Peserta\PsikotesController::class, 'store'])->name('peserta.psikotes.store');
Route::get('/psikotes/hasil', [App\Http\Controllers\Peserta\PsikotesController::class, 'hasil'])->name('peserta.psikotes.hasil');

Route::post('/portal/logout', [\App\Http\Controllers\Peserta\PortalController::class, 'logout'])->name('peserta.logout');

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
    Route::get('/rohani/{pendaftaran}/input', [HasilRohaniController::class, 'create'])->name('rohani.create');
    Route::post('/rohani/{pendaftaran}', [HasilRohaniController::class, 'store'])->name('rohani.store');

    // Bebas Narkoba
    Route::get('/narkoba', [HasilNarkobaController::class, 'index'])->name('narkoba.index');
    Route::get('/narkoba/{pendaftaran}/input', [HasilNarkobaController::class, 'create'])->name('narkoba.create');
    Route::post('/narkoba/{pendaftaran}', [HasilNarkobaController::class, 'store'])->name('narkoba.store');
    Route::get('/psikotest', [App\Http\Controllers\Admin\HasilPsikotesController::class, 'index'])->name('psikotest.index');
    Route::get('/psikotest/{id}', [App\Http\Controllers\Admin\HasilPsikotesController::class, 'show'])->name('psikotest.show');

    Route::resource('users', UserController::class)->middleware('admin');

    // Laporan & Pengaturan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    Route::get('/laporan/{pendaftaran}', [LaporanController::class, 'show'])->name('laporan.show');
});
