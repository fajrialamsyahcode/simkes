<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->string('nama_dokter')->nullable()->after('keterangan')->comment('Nama dokter yang bertugas');
            $table->decimal('harga', 12, 2)->default(0)->after('nama_dokter')->comment('Harga layanan di slot ini');
        });
    }

    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropColumn(['nama_dokter', 'harga']);
        });
    }
};
