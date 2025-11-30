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
            // Remove the if-check temporarily for maximum force, then add back.
            // Or, ensure it's correct. For this specific case,
            // let's try without the if-check first to ensure the alter runs.
            // If it fails with "column already exists", you can add the if-check back.
            
            // For this one time, let's remove the if-check to see if the ALTER command executes.
            $table->foreignId('asset_id')
                  ->nullable()
                  ->constrained('assets')
                  ->onDelete('set null')
                  ->after('asset_model_id'); // Place it after asset_model_id for logical order
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            // Ensure this is safe if column doesn't exist
            if (Schema::hasColumn('requests', 'asset_id')) {
                $table->dropForeign(['asset_id']);
                $table->dropColumn('asset_id');
            }
        });
    }
};