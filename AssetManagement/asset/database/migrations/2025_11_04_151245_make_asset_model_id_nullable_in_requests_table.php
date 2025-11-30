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
            // Change the asset_model_id column to be nullable
            $table->foreignId('asset_model_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // If you ever need to revert, you could make it non-nullable again,
            // but be aware this would fail if there are existing nulls.
            // For simplicity, we might just drop it or leave it as is.
            // A common practice for down is to revert to the previous state.
            // However, making a foreign key NOT NULL is tricky if existing data has NULL.
            // For this scenario, if you truly need to roll back, ensure no nulls exist.
            // For production, you might carefully consider if `change()` is enough or if more complex rollback is needed.
            // For now, let's assume `nullable(false)` is the direct inverse.
            $table->foreignId('asset_model_id')->nullable(false)->change();
        });
    }
};