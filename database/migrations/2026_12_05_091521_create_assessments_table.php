
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {

            $table->id('assessment_id');

            // Course Foreign Key
            $table->foreignId('course_id')
                ->constrained('courses', 'course_id')
                ->cascadeOnDelete();

            // Assessment Information
            $table->string('assessment_code', 50)->unique();
            $table->string('assessment_title');
            $table->text('description')->nullable();

            $table->enum('assessment_type', [
                'multiple_choice'
            ])->default('multiple_choice');

            $table->enum('status', [
                'Draft',
                'Published'
            ])->default('Draft');

            $table->decimal('passing_score', 5, 2)->default(0);

            // Created By Foreign Key
            $table->unsignedBigInteger('created_by')->nullable();

            $table->foreign('created_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();

            // Updated By Foreign Key
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('updated_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
