<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->string('batch_name')->nullable()->after('code');
            $table->decimal('value', 8, 2)->nullable()->after('batch_name');
            $table->integer('validity_hours')->nullable()->after('value');
            $table->integer('data_limit_mb')->nullable()->after('validity_hours');
            $table->integer('speed_limit_kbps')->nullable()->after('data_limit_mb');
            $table->enum('status', ['active', 'used', 'expired', 'inactive'])->default('active')->after('speed_limit_kbps');
            
            // Make plan_id nullable since we're now using batch approach
            $table->uuid('plan_id')->nullable()->change();
            $table->timestamp('expires_at')->nullable()->change();
            $table->uuid('created_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn([
                'batch_name', 
                'value', 
                'validity_hours', 
                'data_limit_mb', 
                'speed_limit_kbps', 
                'status'
            ]);
            
            // Revert nullable changes
            $table->uuid('plan_id')->nullable(false)->change();
            $table->timestamp('expires_at')->nullable(false)->change();
            $table->uuid('created_by')->nullable(false)->change();
        });
    }
};
