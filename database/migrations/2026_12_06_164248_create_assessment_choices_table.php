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
        Schema::create('assessment_choices', function (Blueprint $table) {
            $table->id('choice_id');

            $table->unsignedBigInteger('question_id');

            $table->text('choice_text');

            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('order_number')->default(1);

            $table->timestamps();

            $table->foreign('question_id')
                ->references('question_id')
                ->on('assessment_questions')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_choices');
    }
};
