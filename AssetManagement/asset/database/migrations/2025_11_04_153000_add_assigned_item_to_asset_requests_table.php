<?php
// database/migrations/<timestamp>_add_assigned_item_to_asset_requests_table.php - NEW FILE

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
            // Add a foreign key for the assigned asset (if it's a primary asset like a laptop)
            $table->foreignId('assigned_asset_id')->nullable()->constrained('assets')->onDelete('set null');

            // Add a foreign key for the assigned accessory (if it's an accessory like a keyboard)
            $table->foreignId('assigned_accessory_id')->nullable()->constrained('accessories')->onDelete('set null');

            // Add a column to store the date the request was approved/processed
            $table->timestamp('processed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropForeign(['assigned_asset_id']);
            $table->dropColumn('assigned_asset_id');

            $table->dropForeign(['assigned_accessory_id']);
            $table->dropColumn('assigned_accessory_id');

            $table->dropColumn('processed_at');
        });
    }
};