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
        Schema::create('mmgay_3918_hindi', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('sr_no')->nullable();
            $table->unsignedInteger('phase')->nullable();
            $table->string('district_name', 150)->nullable()->index();
            $table->string('block_name', 150)->nullable();
            $table->string('village_name', 150)->nullable();
            $table->string('owner_name', 255)->nullable();
            $table->string('father_husband_name', 255)->nullable();
            $table->string('registration_no', 100)->nullable()->index();
            $table->string('ppp_id', 50)->nullable()->index();
            $table->string('plot_no', 50)->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mmgay_3918_hindi');
    }
};
