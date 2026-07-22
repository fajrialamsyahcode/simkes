<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank')->comment('Contoh: BRI, BNI, BCA');
            $table->string('no_rekening');
            $table->string('atas_nama');
            $table->string('gambar_qris')->nullable()->comment('Path file gambar QRIS');
            $table->text('keterangan')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_pembayarans');
    }
};
