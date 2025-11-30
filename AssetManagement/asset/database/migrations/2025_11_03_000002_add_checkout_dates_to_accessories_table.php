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
        if (Schema::hasTable('accessories')) {
            Schema::table('accessories', function (Blueprint $table) {
                if (!Schema::hasColumn('accessories', 'checked_out_at')) {
                    $table->timestamp('checked_out_at')->nullable()->after('status');
                }
                if (!Schema::hasColumn('accessories', 'expected_checkin_date')) {
                    $table->date('expected_checkin_date')->nullable()->after('checked_out_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('accessories')) {
            Schema::table('accessories', function (Blueprint $table) {
                if (Schema::hasColumn('accessories', 'expected_checkin_date')) {
                    $table->dropColumn('expected_checkin_date');
                }
                if (Schema::hasColumn('accessories', 'checked_out_at')) {
                    $table->dropColumn('checked_out_at');
                }
            });
        }
    }
};