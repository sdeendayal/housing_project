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
        if (Schema::hasTable('ews_allotted_8')) {
            Schema::table('ews_allotted_8', function (Blueprint $table) {
                if (!Schema::hasColumn('ews_allotted_8', 'cast_category')) {
                    $table->string('cast_category', 100)->nullable()->index()->after('flat_no');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ews_allotted_8')) {
            Schema::table('ews_allotted_8', function (Blueprint $table) {
                if (Schema::hasColumn('ews_allotted_8', 'cast_category')) {
                    $table->dropIndex(['cast_category']);
                    $table->dropColumn('cast_category');
                }
            });
        }
    }
};
