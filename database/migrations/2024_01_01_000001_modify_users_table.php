<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->after('id')->nullable();
            $table->string('last_name', 100)->after('first_name')->nullable();
            $table->string('phone', 20)->nullable()->after('password');
            $table->string('province_city', 100)->nullable()->after('phone');
            $table->string('country', 100)->default('Indonesia')->after('province_city');
            $table->text('description')->nullable()->after('country');
            $table->string('avatar', 255)->nullable()->after('description');
            $table->enum('role', ['user', 'admin'])->default('user')->after('avatar');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'phone', 'province_city', 'country', 'description', 'avatar', 'role']);
        });
    }
};
