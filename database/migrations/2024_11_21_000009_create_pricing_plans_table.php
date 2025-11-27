<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pricing_tab_id')->constrained('pricing_tabs')->onDelete('cascade');
            $table->string('name'); // e.g., "1 Month", "3 Months"
            $table->decimal('price', 10, 2);
            $table->string('currency', 10)->default('USD');
            $table->integer('duration_months'); // 1, 3, 6, 12
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->enum('popular', ['yes', 'no'])->default('no');
            $table->enum('checkout_type', ['whatsapp', 'link'])->default('link');
            $table->text('checkout_value')->nullable(); // WhatsApp number or URL
            $table->integer('sorting')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
