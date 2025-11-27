<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('max_devices')->default(1)->after('plan_ends_at');
            $table->string('m3u_token', 64)->unique()->nullable()->after('max_devices');
            $table->timestamp('last_connection_at')->nullable()->after('m3u_token');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['max_devices', 'm3u_token', 'last_connection_at']);
        });
    }
};
