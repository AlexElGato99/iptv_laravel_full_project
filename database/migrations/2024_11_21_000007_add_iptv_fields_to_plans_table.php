<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->integer('max_devices')->default(1)->after('sorting');
            $table->integer('trial_days')->default(0)->after('max_devices');
            $table->json('allowed_categories')->nullable()->after('trial_days');
        });
    }

    public function down()
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['max_devices', 'trial_days', 'allowed_categories']);
        });
    }
};
