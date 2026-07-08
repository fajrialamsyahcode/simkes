<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suket_rohanis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->foreign('pendaftaran_id', 'fk_suket_rohanis_pendaftaran')
                  ->references('id')->on('pendaftarans')
                  ->cascadeOnDelete();
            $table->index('pendaftaran_id');
            $table->string('no_rm', 30)->index();

            // Hasil pemeriksaan psikiatrik (diisi dokter/petugas)
            $table->text('psikopatologi')->nullable();
            $table->text('kepribadian')->nullable();
            $table->text('kecerdasan')->nullable();
            $table->text('fungsi_eksekutif')->nullable();

            $table->enum('status_hasil', ['sehat_jiwa', 'tidak_sehat_jiwa'])->nullable();
            $table->text('catatan')->nullable();

            // Dokumen surat final
            $table->string('file_surat')->nullable();
            $table->string('token_verifikasi', 64)->nullable()->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suket_rohanis');
    }
};
