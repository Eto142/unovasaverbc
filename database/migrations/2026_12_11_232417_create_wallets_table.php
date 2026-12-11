<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletsTable extends Migration
{
    public function up()
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->string('wallet_name');        // e.g. "Bitcoin", "USDT TRC-20"
            $table->string('wallet_type');        // e.g. "BTC", "ETH", "USDT", "LTC"
            $table->string('wallet_address');     // the deposit address
            $table->string('wallet_image')->nullable(); // optional QR code image
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallets');
    }
}
