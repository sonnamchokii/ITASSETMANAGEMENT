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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_tag')->unique()->nullable()->comment('Barcode or unique identifier');
            $table->string('serial')->unique()->nullable();
            $table->foreignId('model_id')->nullable()->constrained('asset_models')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->comment('Assigned user ID');
            $table->string('status')->default('Available')->comment('e.g., Available, Assigned, Maintenance');
            $table->timestamp('checked_out_at')->nullable()->comment('Date and time asset was checked out');
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 8, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};