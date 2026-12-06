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
        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id('question_id');

            $table->unsignedBigInteger('assessment_id');

            $table->text('question_text');

            $table->string('question_type')->default('multiple_choice');

            $table->decimal('points', 5, 2)->default(1.00);

            $table->unsignedInteger('order_number')->default(1);

            $table->timestamps();

            $table->foreign('assessment_id')
                ->references('assessment_id')
                ->on('assessments')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_questions');
    }
};
