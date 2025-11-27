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
        // For MariaDB, we need to use CHANGE instead of RENAME COLUMN
        \DB::statement("ALTER TABLE pricing_plans CHANGE popular popular_badge VARCHAR(50) NULL");
        
        // Update existing records: 'yes' -> 'Popular', 'no' -> null
        \DB::table('pricing_plans')->where('popular_badge', 'yes')->update(['popular_badge' => 'Popular']);
        \DB::table('pricing_plans')->where('popular_badge', 'no')->update(['popular_badge' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::statement("ALTER TABLE pricing_plans CHANGE popular_badge popular ENUM('yes', 'no') DEFAULT 'no'");
    }
};
