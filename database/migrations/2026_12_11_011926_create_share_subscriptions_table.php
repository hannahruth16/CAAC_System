<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('share_subscriptions', function (Blueprint $table) {
            $table->id('share_subscription_id');

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('registration_id');

            $table->string('payment_purpose')->default('Share Subscription');

            $table->decimal('declared_amount', 12, 2);

            $table->enum('payment_channel', [
                'GCash',
                'BDO',
                'MariBank',
            ]);

            $table->string('transaction_ref_no');

            $table->string('proof_of_payment');

            $table->enum('status', [
                'Submitted',
                'Returned',
                'Resubmitted',
                'Verified',
                'Rejected',
            ])->default('Pending');

            $table->text('admin_remarks')->nullable();

            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            // Applicant relationships
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('registration_id')
                ->references('registration_id')
                ->on('registrations')
                ->cascadeOnDelete();

            // Admin verifier relationship
            $table->foreign('verified_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();

            $table->index(['user_id', 'status']);
            $table->index('registration_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_subscriptions');
    }
};