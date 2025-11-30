<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\Accessory;
use App\Models\Activity;
use App\Models\User;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        // 1. Generate Checkout history for currently assigned Assets
        $assignedAssets = Asset::whereNotNull('user_id')->get();
        foreach ($assignedAssets as $asset) {
            Activity::create([
                'user_id' => $admin->id,
                'action_type' => 'checkout',
                'itemable_type' => Asset::class,
                'itemable_id' => $asset->id,
                'target_user_id' => $asset->user_id,
                'notes' => 'Initial assignment (Seeded)',
                'created_at' => $asset->checked_out_at ?? now(),
            ]);
        }

        // 2. Generate Checkout history for currently assigned Accessories
        $assignedAccessories = Accessory::whereNotNull('user_id')->get();
        foreach ($assignedAccessories as $acc) {
            Activity::create([
                'user_id' => $admin->id,
                'action_type' => 'checkout',
                'itemable_type' => Accessory::class,
                'itemable_id' => $acc->id,
                'target_user_id' => $acc->user_id,
                'notes' => 'Initial assignment (Seeded)',
                'created_at' => $acc->checked_out_at ?? now(),
            ]);
        }

        $this->command->info('Activity history generated for assigned items!');
    }
}