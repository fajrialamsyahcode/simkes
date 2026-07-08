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
        Schema::create('big_five_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id')->unique();
            $table->foreign('pendaftaran_id')->references('id')->on('pendaftarans')->cascadeOnDelete();

            // Extraversion
            $table->integer('extraversion_score');
            $table->decimal('extraversion_avg', 5, 2);
            $table->enum('extraversion_level', ['Rendah', 'Sedang', 'Tinggi']);

            // Agreeableness
            $table->integer('agreeableness_score');
            $table->decimal('agreeableness_avg', 5, 2);
            $table->enum('agreeableness_level', ['Rendah', 'Sedang', 'Tinggi']);

            // Conscientiousness
            $table->integer('conscientiousness_score');
            $table->decimal('conscientiousness_avg', 5, 2);
            $table->enum('conscientiousness_level', ['Rendah', 'Sedang', 'Tinggi']);

            // Neuroticism
            $table->integer('neuroticism_score');
            $table->decimal('neuroticism_avg', 5, 2);
            $table->enum('neuroticism_level', ['Rendah', 'Sedang', 'Tinggi']);

            // Openness
            $table->integer('openness_score');
            $table->decimal('openness_avg', 5, 2);
            $table->enum('openness_level', ['Rendah', 'Sedang', 'Tinggi']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('big_five_results');
    }
};
