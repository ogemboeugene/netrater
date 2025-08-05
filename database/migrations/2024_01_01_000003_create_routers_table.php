<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create routers table migration for NetRator WiFi Billing System
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('routers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('type', ['mikrotik', 'ubiquiti', 'other'])->default('mikrotik');
            $table->string('ip_address'); // IP address as string for MySQL compatibility
            $table->integer('api_port')->default(8728);
            $table->text('username'); // Encrypted username
            $table->text('password'); // Encrypted password
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->json('configuration')->nullable(); // Router-specific configuration
            $table->timestamps();

            // Indexes for performance
            $table->index(['ip_address', 'is_active']);
            $table->index(['type', 'is_active']);
            $table->index('location');
            $table->index('last_seen_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routers');
    }
};
