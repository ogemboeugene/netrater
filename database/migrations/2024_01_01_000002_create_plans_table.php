<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create plans table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['time', 'data', 'hybrid', 'subscription'])->default('time');
            $table->integer('duration_minutes')->nullable(); // Time limit in minutes
            $table->bigInteger('data_limit_mb')->nullable(); // Data limit in MB
            $table->integer('bandwidth_limit_kbps')->nullable(); // Bandwidth limit in Kbps
            $table->decimal('price', 10, 2); // Price with 2 decimal places
            $table->string('currency', 3)->default('USD');
            $table->boolean('is_active')->default(true);
            $table->integer('trial_duration_minutes')->nullable(); // Trial period
            $table->integer('max_devices')->default(1); // Maximum concurrent devices
            $table->timestamps();

            // Indexes for performance
            $table->index(['type', 'is_active']);
            $table->index(['price', 'currency']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
