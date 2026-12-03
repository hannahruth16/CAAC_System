
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_id')
                ->constrained('payments')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('reviewed_by');

            $table->enum('decision', [
                'approved',
                'returned',
                'rejected'
            ]);

            $table->text('remarks')->nullable();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->foreign('reviewed_by')
                ->references('user_id')
                ->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_reviews');
    }
};