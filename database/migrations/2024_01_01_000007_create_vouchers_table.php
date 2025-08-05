<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create vouchers table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 20)->unique(); // Unique voucher code
            $table->uuid('plan_id'); // Associated plan
            $table->text('qr_code')->nullable(); // Base64 encoded QR code
            $table->integer('max_uses')->default(1); // Maximum number of uses
            $table->integer('used_count')->default(0); // Current usage count
            $table->integer('max_devices')->default(1); // Max devices per voucher
            $table->timestamp('expires_at'); // Expiration date
            $table->boolean('is_active')->default(true);
            $table->uuid('created_by'); // Admin who created the voucher
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            // Indexes for performance
            $table->index('code'); // Primary lookup index
            $table->index(['plan_id', 'is_active']);
            $table->index(['expires_at', 'is_active']);
            $table->index(['used_count', 'max_uses']);
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
