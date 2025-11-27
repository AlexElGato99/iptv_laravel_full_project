<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('host');
            $table->integer('port')->default(8080);
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->text('notes')->nullable();
            $table->integer('max_connections')->default(1000);
            $table->integer('current_connections')->default(0);
            $table->enum('status', ['active', 'disable', 'maintenance'])->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('servers');
    }
};
