<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->timestamp('batas_bayar_at')->nullable()->after('bukti_bayar')->comment('Batas waktu bayar (30 menit dari pendaftaran)');
            $table->enum('status_kehadiran', ['hadir', 'tidak_hadir'])->nullable()->after('batas_bayar_at')->comment('Kehadiran peserta di hari H');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['batas_bayar_at', 'status_kehadiran']);
        });
    }
};
