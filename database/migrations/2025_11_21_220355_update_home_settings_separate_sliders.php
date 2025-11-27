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
        Schema::table('home_settings', function (Blueprint $table) {
            $table->json('featured_channels_slider')->nullable()->after('featured_channels_title');
            $table->json('popular_categories_slider')->nullable()->after('popular_categories_title');
            $table->dropColumn('logo_slider_images');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            $table->json('logo_slider_images')->nullable();
            $table->dropColumn(['featured_channels_slider', 'popular_categories_slider']);
        });
    }
};
