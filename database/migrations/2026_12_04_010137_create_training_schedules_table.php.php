<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();

            // User's course enrollment
            $table->foreignId('user_course_id')
                ->unique()
                ->constrained('user_courses')
                ->cascadeOnDelete();

            // Webinar details
            $table->date('webinar_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('webinar_link', 2048);

            // Assessment availability
            $table->boolean('assessment_enabled')->default(false);

            // Training Committee personnel who assigned the schedule
            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained(table: 'users', column: 'user_id')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
    }
};