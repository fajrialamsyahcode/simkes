<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE jadwals MODIFY COLUMN jenis_layanan VARCHAR(50) NOT NULL COMMENT 'Jenis layanan (sehat_jasmani, sehat_jiwa, bebas_napza)'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE jadwals MODIFY COLUMN jenis_layanan ENUM('sehat_jasmani', 'bebas_napza') NOT NULL");
    }
};
