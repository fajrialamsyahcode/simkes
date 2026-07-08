<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();

            // Sesi Draft / Kiosk
            $table->string('kode_antrean', 20)->unique()->index();
            $table->string('token_pendaftaran', 64)->nullable()->unique(); // URL token
            $table->enum('status', ['draft', 'menunggu', 'diperiksa', 'selesai'])->default('draft');

            // Nomor Rekam Medik (Di-generate setelah pasien submit)
            $table->string('no_rm', 30)->nullable()->unique()->index();

            // Layanan yang dipilih oleh petugas di awal
            $table->enum('jenis_layanan', ['sehat_jasmani', 'sehat_rohani', 'bebas_napza']);
            $table->date('tanggal_pemeriksaan')->nullable(); // Default hari ini saat di-generate

            // Data Pribadi (Diisi oleh pasien di form HP) - Nullable saat status 'draft'
            $table->string('nama_lengkap')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('keperluan')->nullable();

            // Foto
            $table->string('foto')->nullable();

            // Pembayaran
            $table->boolean('status_bayar')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
