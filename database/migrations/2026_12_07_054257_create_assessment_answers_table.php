<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->bigIncrements('answer_id');

            $table->unsignedBigInteger('attempt_id');
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('choice_id')->nullable();

            $table->boolean('is_correct')->default(false);

            $table->decimal('points_earned', 8, 2)->default(0);

            $table->timestamps();

            $table->foreign('attempt_id')
                ->references('attempt_id')
                ->on('assessment_attempts')
                ->cascadeOnDelete();

            $table->foreign('question_id')
                ->references('question_id')
                ->on('assessment_questions')
                ->cascadeOnDelete();

            $table->foreign('choice_id')
                ->references('choice_id')
                ->on('assessment_choices')
                ->nullOnDelete();

            $table->unique(
                ['attempt_id', 'question_id'],
                'attempt_question_answer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
    }
};