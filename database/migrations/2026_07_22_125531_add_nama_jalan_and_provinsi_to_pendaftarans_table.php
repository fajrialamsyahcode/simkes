<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Provinsi (selalu Sulawesi Selatan)
            $table->string('provinsi')->nullable()->default('SULAWESI SELATAN')->after('keperluan');
            // Nama jalan / perumahan (terpisah dari nomor rumah yang ada di kolom alamat)
            $table->string('nama_jalan')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['provinsi', 'nama_jalan']);
        });
    }
};
