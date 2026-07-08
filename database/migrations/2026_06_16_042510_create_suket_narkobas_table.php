<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suket_narkobas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->foreign('pendaftaran_id', 'fk_suket_narkobas_pendaftaran')
                  ->references('id')->on('pendaftarans')
                  ->cascadeOnDelete();
            $table->index('pendaftaran_id');
            $table->string('no_rm', 30)->index();

            // Parameter yang dipilih peserta saat daftar
            $table->enum('parameter', ['3', '6']);

            // Parameter 3 (wajib ada di parameter 3 dan 6)
            $table->enum('amp_met', ['negatif', 'positif'])->nullable(); // Amphetamine/Methamphetamine
            $table->enum('thc', ['negatif', 'positif'])->nullable();     // Ganja
            $table->enum('mop_opi', ['negatif', 'positif'])->nullable(); // Morfin/Opiat

            // Parameter 6 tambahan
            $table->enum('bzo', ['negatif', 'positif'])->nullable();     // Benzodiazepine
            $table->enum('coc', ['negatif', 'positif'])->nullable();     // Cocaine
            $table->enum('bar_mdma', ['negatif', 'positif'])->nullable(); // Barbiturat/MDMA

            $table->enum('status_hasil', ['bebas_napza', 'terdeteksi_napza'])->nullable();
            $table->text('catatan')->nullable();

            // Dokumen surat final
            $table->string('file_surat')->nullable();
            $table->string('token_verifikasi', 64)->nullable()->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suket_narkobas');
    }
};
