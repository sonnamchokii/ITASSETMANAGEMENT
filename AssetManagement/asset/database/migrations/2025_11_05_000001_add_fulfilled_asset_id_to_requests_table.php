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
        Schema::table('requests', function (Blueprint $table) {
            if (!Schema::hasColumn('requests', 'fulfilled_asset_id')) {
                $table->foreignId('fulfilled_asset_id')
                      ->nullable()
                      ->constrained('assets')
                      ->onDelete('set null')
                      ->after('admin_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            if (Schema::hasColumn('requests', 'fulfilled_asset_id')) {
                $table->dropForeign(['fulfilled_asset_id']);
                $table->dropColumn('fulfilled_asset_id');
            }
        });
    }
};