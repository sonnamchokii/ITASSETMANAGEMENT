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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Admin/User who performed the action');
            $table->string('action_type'); // e.g., 'checkout', 'checkin'
            
            // Polymorphic relation to handle both Assets and Accessories
            $table->unsignedBigInteger('itemable_id');
            $table->string('itemable_type');

            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete()->comment('User receiving the item');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};