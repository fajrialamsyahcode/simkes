<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Relasi ke akun peserta yang login (nullable agar data lama tetap valid)
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            // Relasi ke slot jadwal yang dipilih (nullable: jiwa tidak pakai jadwal)
            $table->foreignId('jadwal_id')->nullable()->after('user_id')->constrained('jadwals')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['jadwal_id']);
            $table->dropColumn(['user_id', 'jadwal_id']);
        });
    }
};
