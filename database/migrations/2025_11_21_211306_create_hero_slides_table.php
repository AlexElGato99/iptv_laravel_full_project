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
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('gradient')->default('from-blue-900 via-purple-900 to-gray-950');
            $table->string('button_text')->default('Buy Now');
            $table->string('button_url')->default('/pricing');
            $table->string('secondary_button_text')->default('Free Trial');
            $table->string('secondary_button_url')->default('/register');
            $table->integer('sorting')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
