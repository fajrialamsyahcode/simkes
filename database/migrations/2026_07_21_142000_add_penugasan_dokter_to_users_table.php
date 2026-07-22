<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Penugasan dokter: layanan spesifik yang ditangani dokter ini
            // Bisa lebih dari satu nilai, disimpan per baris di tabel pivot
            // Kita gunakan kolom JSON untuk simplisitas
            $table->json('penugasan_dokter')->nullable()->after('jabatan')
                ->comment('Penugasan layanan dokter: sehat_jasmani, sehat_rohani, napza_3, napza_6');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('penugasan_dokter');
        });
    }
};
