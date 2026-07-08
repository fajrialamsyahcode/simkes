<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('big_five_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor')->unique();
            $table->text('pernyataan');
            $table->enum('dimensi', ['Extraversion', 'Agreeableness', 'Conscientiousness', 'Neuroticism', 'Openness']);
            $table->boolean('is_reverse')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('big_five_questions');
    }
};
