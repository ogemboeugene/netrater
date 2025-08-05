<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create payments table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('plan_id')->nullable(); // For one-time plan purchases
            $table->unsignedBigInteger('subscription_id')->nullable(); // For subscription payments
            $table->decimal('amount', 10, 2); // Payment amount
            $table->string('currency', 3)->default('USD');
            $table->enum('gateway', ['stripe', 'paypal', 'flutterwave', 'mpesa']);
            $table->string('gateway_transaction_id')->nullable(); // Gateway transaction reference
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->json('metadata')->nullable(); // Gateway-specific data
            $table->timestamp('processed_at')->nullable(); // When payment was completed
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
            $table->foreign('subscription_id')->references('id')->on('subscriptions')->onDelete('set null');

            // Indexes for performance and reporting
            $table->index(['user_id', 'status']);
            $table->index(['gateway', 'status']);
            $table->index(['status', 'processed_at']);
            $table->index('gateway_transaction_id');
            $table->index(['amount', 'currency']);
            $table->index('processed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
