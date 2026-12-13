<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'wallet_type')) {
                $table->string('wallet_type')->nullable()->after('transaction_description');
            }
            if (!Schema::hasColumn('transactions', 'wallet_address')) {
                $table->string('wallet_address')->nullable()->after('wallet_type');
            }
            if (!Schema::hasColumn('transactions', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('wallet_address');
            }
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['wallet_type', 'wallet_address', 'bank_name']);
        });
    }
};
