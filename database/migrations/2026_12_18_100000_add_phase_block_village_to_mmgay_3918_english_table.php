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
        Schema::table('mmgay_3918_english', function (Blueprint $table) {
            if (! Schema::hasColumn('mmgay_3918_english', 'phase')) {
                $table->unsignedInteger('phase')->nullable()->after('scheme_name');
            }
            if (! Schema::hasColumn('mmgay_3918_english', 'block_name')) {
                $table->string('block_name', 150)->nullable()->after('district_name');
            }
            if (! Schema::hasColumn('mmgay_3918_english', 'village_name')) {
                $table->string('village_name', 150)->nullable()->after('block_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mmgay_3918_english', function (Blueprint $table) {
            $columns = array_filter(
                ['phase', 'block_name', 'village_name'],
                fn (string $column): bool => Schema::hasColumn('mmgay_3918_english', $column)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
