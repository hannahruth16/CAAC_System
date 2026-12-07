
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_course_id')
                ->constrained('user_courses')
                ->cascadeOnDelete();

            $table->decimal('amount', 10, 2);

            $table->string('reference_number')->nullable();

            $table->string('proof_of_payment');

            $table->enum('payment_status', [
                'submitted',
                'verified',
                'returned',
                'rejected',
                'resubmitted',
            ])->default('submitted');

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};