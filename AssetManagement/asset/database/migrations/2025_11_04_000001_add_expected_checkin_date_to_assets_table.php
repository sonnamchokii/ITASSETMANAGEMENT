<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'expected_checkin_date')) {
                $table->date('expected_checkin_date')->nullable()->after('checked_out_at');
            }
        });
    }

    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'expected_checkin_date')) {
                $table->dropColumn('expected_checkin_date');
            }
        });
    }
};