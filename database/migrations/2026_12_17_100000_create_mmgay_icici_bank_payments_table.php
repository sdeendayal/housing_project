<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mmgay_icici_bank_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id')->nullable()->unique();
            $table->string('payment_mode', 50)->nullable();
            $table->unsignedBigInteger('flat_id')->nullable()->index();
            $table->unsignedBigInteger('owner_id')->nullable()->index();
            $table->string('receipt_no', 100)->nullable()->index();
            $table->decimal('paid_amount', 12, 2)->nullable();
            $table->dateTime('payment_date')->nullable()->index();
            $table->unsignedInteger('company_id')->nullable();
            $table->string('utr_no', 100)->nullable()->index();
            $table->string('transaction_no', 100)->nullable()->index();
            $table->dateTime('settlement_date')->nullable();
            $table->string('payment_status', 50)->nullable()->index();
            $table->text('payment_response')->nullable();
            $table->string('source_type', 100)->nullable();
            $table->string('source_id', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->dateTime('created_date')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->dateTime('updated_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mmgay_icici_bank_payments');
    }
};
