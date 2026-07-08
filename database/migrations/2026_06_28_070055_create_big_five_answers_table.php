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
        Schema::create('big_five_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id');
            $table->foreign('pendaftaran_id')->references('id')->on('pendaftarans')->cascadeOnDelete();

            $table->unsignedBigInteger('big_five_question_id');
            $table->foreign('big_five_question_id')->references('id')->on('big_five_questions')->cascadeOnDelete();

            $table->tinyInteger('skor')->comment('1-5');
            $table->timestamps();

            // Satu pendaftaran hanya punya 1 jawaban per soal
            $table->unique(['pendaftaran_id', 'big_five_question_id'], 'pendaftaran_question_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('big_five_answers');
    }
};
