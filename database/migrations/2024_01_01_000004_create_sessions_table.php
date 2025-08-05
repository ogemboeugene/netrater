<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create sessions table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->uuid('plan_id');
            $table->uuid('router_id');
            $table->string('mac_address', 17); // MAC address format XX:XX:XX:XX:XX:XX
                        $table->string('ip_address'); // IP address as string for MySQL compatibility
            $table->text('user_agent')->nullable(); // Browser/device info
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_minutes')->default(0); // Total session duration
            $table->bigInteger('data_used_mb')->default(0); // Data used in MB
            $table->enum('status', ['active', 'expired', 'terminated'])->default('active');
            $table->string('termination_reason')->nullable();
            $table->string('location')->nullable(); // Physical location
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->foreign('router_id')->references('id')->on('routers')->onDelete('cascade');

            // Indexes for performance and reporting
            $table->index(['user_id', 'status']);
            $table->index(['router_id', 'status']);
            $table->index(['status', 'started_at']);
            $table->index(['started_at', 'ended_at']);
            $table->index('mac_address');
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
