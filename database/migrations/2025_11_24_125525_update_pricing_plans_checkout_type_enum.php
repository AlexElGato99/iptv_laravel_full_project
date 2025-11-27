<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change checkout_type from enum to string to support more payment gateways
        DB::statement("ALTER TABLE `pricing_plans` MODIFY `checkout_type` VARCHAR(50) DEFAULT 'link'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum
        DB::statement("ALTER TABLE `pricing_plans` MODIFY `checkout_type` ENUM('whatsapp', 'link') DEFAULT 'link'");
    }
};
