<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_tabs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "1 Device", "2 Devices"
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('device_count')->default(1);
            $table->integer('sorting')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_tabs');
    }
};
