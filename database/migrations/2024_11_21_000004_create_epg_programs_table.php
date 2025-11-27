<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('epg_programs', function (Blueprint $table) {
            $table->id();
            $table->string('epg_id')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->string('category')->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
            
            $table->index(['epg_id', 'start_time']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('epg_programs');
    }
};
