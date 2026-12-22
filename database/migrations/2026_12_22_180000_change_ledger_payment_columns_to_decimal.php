<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ledger')) {
            return;
        }

        Schema::table('ledger', function (Blueprint $table) {
            $table->decimal('CalculatedAmount', 15, 2)->default(0)->change();
            $table->decimal('Payment', 15, 2)->default(0)->change();
            $table->decimal('RemainingBalance', 15, 2)->default(0)->change();
            $table->decimal('Payable_amount', 15, 2)->default(0)->change();
            $table->decimal('balance_amount', 15, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('ledger')) {
            return;
        }

        Schema::table('ledger', function (Blueprint $table) {
            $table->integer('CalculatedAmount')->default(0)->change();
            $table->integer('Payment')->default(0)->change();
            $table->integer('RemainingBalance')->default(0)->change();
            $table->integer('Payable_amount')->default(0)->change();
            $table->integer('balance_amount')->default(0)->change();
        });
    }
};
