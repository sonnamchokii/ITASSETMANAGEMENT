// Original create_requests_table (now with user_id, asset_model_id)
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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('asset_model_id')->constrained('asset_models')->onDelete('cascade'); // <<< THIS LINE
            $table->date('needed_by_date')->nullable();
            $table->text('justification')->nullable();
            $table->string('status')->default('Pending')->comment('e.g., Pending, Approved, Denied, Fulfilled');
            $table->text('admin_notes')->nullable();
            // We'll add asset_id, fulfilled_asset_id, and type in separate migrations later,
            // to avoid complex interdependencies in creation migrations.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};