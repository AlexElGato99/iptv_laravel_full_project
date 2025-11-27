<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('channels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained('channel_categories')->onDelete('set null');
            $table->foreignId('server_id')->nullable()->constrained('servers')->onDelete('set null');
            $table->string('logo')->nullable();
            $table->string('stream_url');
            $table->string('epg_id')->nullable();
            $table->integer('sorting')->default(0);
            $table->enum('quality', ['SD', 'HD', 'FHD', '4K'])->default('HD');
            $table->text('description')->nullable();
            $table->json('languages')->nullable();
            $table->enum('member', ['active', 'disable'])->default('disable');
            $table->enum('status', ['active', 'disable'])->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('channels');
    }
};
