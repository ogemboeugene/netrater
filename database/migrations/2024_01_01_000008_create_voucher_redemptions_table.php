<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create voucher_redemptions table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('voucher_redemptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('voucher_id');
            $table->uuid('user_id');
            $table->timestamp('redeemed_at');
            $table->string('device_mac', 17); // MAC address of redeeming device
                        $table->string('ip_address'); // IP address as string for MySQL compatibility
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('voucher_id')->references('id')->on('vouchers')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes for performance
            $table->index(['voucher_id', 'user_id']);
            $table->index(['user_id', 'redeemed_at']);
            $table->index('device_mac');
            $table->index('redeemed_at');

            // Unique constraint to prevent duplicate redemptions
            $table->unique(['voucher_id', 'user_id', 'device_mac']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_redemptions');
    }
};
