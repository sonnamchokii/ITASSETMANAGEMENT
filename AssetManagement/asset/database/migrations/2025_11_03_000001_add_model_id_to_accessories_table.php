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
                if (!Schema::hasColumn('accessories', 'model_id')) {
                    $table->foreignId('model_id')
                          ->nullable()
                          ->constrained('asset_models')
                          ->onDelete('set null')
                          ->after('serial');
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
                if (Schema::hasColumn('accessories', 'model_id')) {
                    $table->dropForeign(['model_id']);
                    $table->dropColumn('model_id');
                }
            });
        }
    }
};

