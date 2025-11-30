<?php
// database/migrations/<timestamp>_ensure_requests_table_columns.php - NEW FILE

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
            // Add fulfilled_asset_id (used by your provided Admin controller)
            if (!Schema::hasColumn('requests', 'fulfilled_asset_id')) {
                $table->foreignId('fulfilled_asset_id')->nullable()->constrained('assets')->onDelete('set null')->after('asset_id');
            }

            // Add assigned_asset_id (from your previous migration, kept for broader compatibility)
            if (!Schema::hasColumn('requests', 'assigned_asset_id')) {
                $table->foreignId('assigned_asset_id')->nullable()->constrained('assets')->onDelete('set null')->after('fulfilled_asset_id');
            }

            // Add assigned_accessory_id (from your previous migration, kept for broader compatibility)
            if (!Schema::hasColumn('requests', 'assigned_accessory_id')) {
                $table->foreignId('assigned_accessory_id')->nullable()->constrained('accessories')->onDelete('set null')->after('assigned_asset_id');
            }

            // Add processed_at (used by your provided Admin controller)
            if (!Schema::hasColumn('requests', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('status');
            }

            // Add admin_notes (used by your provided Admin controller)
            if (!Schema::hasColumn('requests', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('justification');
            }

            // Add type (used by your provided Request model)
            if (!Schema::hasColumn('requests', 'type')) {
                $table->string('type')->default('General')->after('asset_id'); // e.g., 'General', 'Specific'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            if (Schema::hasColumn('requests', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('requests', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
            if (Schema::hasColumn('requests', 'processed_at')) {
                $table->dropColumn('processed_at');
            }
            if (Schema::hasColumn('requests', 'assigned_accessory_id')) {
                $table->dropForeign(['assigned_accessory_id']);
                $table->dropColumn('assigned_accessory_id');
            }
            if (Schema::hasColumn('requests', 'assigned_asset_id')) {
                $table->dropForeign(['assigned_asset_id']);
                $table->dropColumn('assigned_asset_id');
            }
            if (Schema::hasColumn('requests', 'fulfilled_asset_id')) {
                $table->dropForeign(['fulfilled_asset_id']);
                $table->dropColumn('fulfilled_asset_id');
            }
        });
    }
};