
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

            $table->foreignId('user_course_id')
                ->constrained('user_courses')
                ->cascadeOnDelete();

            $table->date('webinar_date');

            $table->time('start_time');
            $table->time('end_time');

            $table->text('webinar_link');

            $table->unsignedBigInteger('scheduled_by');

            $table->boolean('assessment_enabled')->default(false);

            $table->timestamps();

            $table->foreign('scheduled_by')
                ->references('user_id')
                ->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
    }
};