<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->bigIncrements('attempt_id');

            $table->unsignedBigInteger('assessment_id');
            $table->unsignedBigInteger('user_id');

            $table->integer('attempt_number');

            $table->integer('total_questions')->default(0);
            $table->decimal('total_points', 8, 2)->default(0);
            $table->decimal('earned_points', 8, 2)->default(0);
            $table->decimal('score_percentage', 5, 2)->default(0);

            $table->enum('result', ['Passed', 'Failed'])->nullable();

            $table->enum('status', [
                'In Progress',
                'Submitted'
            ])->default('In Progress');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            $table->foreign('assessment_id')
                ->references('assessment_id')
                ->on('assessments')
                ->cascadeOnDelete();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(
                ['assessment_id', 'user_id', 'attempt_number'],
                'assessment_user_attempt_unique'
            );

            $table->index(['user_id', 'assessment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_attempts');
    }
};