<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('share_subscription_reviews', function (Blueprint $table) {

            $table->id('share_subscription_review_id');

            $table->foreignId('share_subscription_id')
                ->constrained('share_subscriptions', 'share_subscription_id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('reviewed_by');

            $table->enum('decision', [
                'Verified',
                'Returned',
                'Rejected',
            ]);

            $table->text('remarks')->nullable();

            $table->timestamp('reviewed_at');

            $table->timestamps();

            $table->foreign('reviewed_by')
                ->references('user_id')
                ->on('users')
                ->restrictOnDelete();

            $table->index(['share_subscription_id', 'reviewed_at']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_subscription_reviews');
    }
};