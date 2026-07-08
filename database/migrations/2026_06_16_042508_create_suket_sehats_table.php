<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suket_sehats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->foreign('pendaftaran_id', 'fk_suket_sehats_pendaftaran')
                  ->references('id')->on('pendaftarans')
                  ->cascadeOnDelete();
            $table->index('pendaftaran_id');
            $table->string('no_rm', 30)->index();

            // Hasil pemeriksaan fisik (diisi petugas)
            $table->string('tekanan_darah', 20)->nullable();  // contoh: "120/80"
            $table->decimal('tinggi_badan', 5, 1)->nullable(); // cm
            $table->decimal('berat_badan', 5, 1)->nullable();  // kg
            $table->decimal('suhu', 4, 1)->nullable();         // °C
            $table->integer('nadi')->nullable();               // per menit

            $table->enum('status_hasil', ['sehat', 'tidak_sehat'])->nullable();
            $table->text('catatan')->nullable();

            // Dokumen surat final
            $table->string('file_surat')->nullable();
            $table->string('token_verifikasi', 64)->nullable()->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suket_sehats');
    }
};
