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
        Schema::table('asset_models', function (Blueprint $table) {
            if (!Schema::hasColumn('asset_models', 'description')) {
                $table->string('description')->nullable()->after('is_requestable');
            }
            if (!Schema::hasColumn('asset_models', 'category')) {
                $table->string('category')->nullable()->after('manufacturer');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_models', function (Blueprint $table) {
            if (Schema::hasColumn('asset_models', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('asset_models', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};