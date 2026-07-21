<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_layanan', ['sehat_jasmani', 'bebas_napza'])->comment('Jadwal hanya untuk tes fisik');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('kuota')->default(10)->comment('Kapasitas maksimal peserta per slot');
            $table->enum('status', ['tersedia', 'penuh', 'ditutup'])->default('tersedia');
            $table->string('keterangan')->nullable()->comment('Catatan tambahan dari ruangan');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
