<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_attempt_questions', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('attempt_id');

            $table->unsignedBigInteger('question_id');

            $table->unsignedInteger('order_number');

            $table->timestamps();

            $table->unique(
                ['attempt_id', 'question_id'],
                'attempt_question_unique'
            );

            $table->unique(
                ['attempt_id', 'order_number'],
                'attempt_question_order_unique'
            );

            $table->foreign('attempt_id')
                ->references('attempt_id')
                ->on('assessment_attempts')
                ->cascadeOnDelete();

            $table->foreign('question_id')
                ->references('question_id')
                ->on('assessment_questions')
                ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_attempt_questions');
    }
};