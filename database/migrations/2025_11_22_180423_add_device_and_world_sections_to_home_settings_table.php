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
            // Supported Devices Section
            $table->string('devices_section_title')->nullable()->after('pricing_section_title');
            $table->text('devices_section_description')->nullable();
            $table->string('devices_section_image')->nullable();
            
            // Channels from World Section
            $table->string('world_channels_section_title')->nullable();
            $table->text('world_channels_section_paragraph')->nullable();
            $table->string('world_channels_section_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            $table->dropColumn([
                'devices_section_title',
                'devices_section_description',
                'devices_section_image',
                'world_channels_section_title',
                'world_channels_section_paragraph',
                'world_channels_section_image'
            ]);
        });
    }
};
