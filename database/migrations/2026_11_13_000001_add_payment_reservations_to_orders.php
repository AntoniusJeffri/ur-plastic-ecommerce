<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('payment_expires_at')->nullable();
            $table->index(['payment_status', 'payment_expires_at']);
            $table->unsignedBigInteger('reserved_promo_id')->nullable();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_status', 'payment_expires_at']);
            $table->dropColumn('reserved_promo_id');
            $table->dropColumn('payment_expires_at');
        });
    }
};
