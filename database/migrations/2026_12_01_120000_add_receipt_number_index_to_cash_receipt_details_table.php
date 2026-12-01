<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add index on cash_receipt_details.receipt_number for fast idempotency lookups
     * during gateway callback, S2S webhook, and transaction reconciliation.
     */
    public function up(): void
    {
        if (! Schema::hasTable('cash_receipt_details')) {
            return;
        }

        $indexes = collect(Schema::getIndexes('cash_receipt_details'))
            ->pluck('name')
            ->toArray();

        if (! in_array('crd_receipt_number_idx', $indexes, true)) {
            Schema::table('cash_receipt_details', function (Blueprint $table) {
                $table->index('receipt_number', 'crd_receipt_number_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('cash_receipt_details')) {
            return;
        }

        $indexes = collect(Schema::getIndexes('cash_receipt_details'))
            ->pluck('name')
            ->toArray();

        if (in_array('crd_receipt_number_idx', $indexes, true)) {
            Schema::table('cash_receipt_details', function (Blueprint $table) {
                $table->dropIndex('crd_receipt_number_idx');
            });
        }
    }
};
