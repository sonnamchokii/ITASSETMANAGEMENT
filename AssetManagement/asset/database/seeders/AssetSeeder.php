<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetModel;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::where('email', 'admin.jnec@rub.edu.bt')->first();
        $regularUser = User::where('email', 'user@example.com')->first();

        // Ensure models exist (using firstOrCreate for idempotency)
        $dellLatitudeModel = AssetModel::firstOrCreate(['name' => 'Dell Latitude 7420']);
        $dellUltraSharpMonitorModel = AssetModel::firstOrCreate(['name' => 'Dell 24" UltraSharp']);
        $logitechMXKeysModel = AssetModel::firstOrCreate(['name' => 'Logitech MX Keys']);
        $logitechMXMaster3Model = AssetModel::firstOrCreate(['name' => 'Logitech MX Master 3']);
        $macbookModel = AssetModel::firstOrCreate(['name' => 'MacBook Pro 14-inch M2']);
        $hpMonitorModel = AssetModel::firstOrCreate(['name' => 'HP EliteDisplay E24 G4']);
        $ipadModel = AssetModel::firstOrCreate(['name' => 'iPad Pro 12.9-inch (6th Gen)']);


        // --- Assets for the "Request an Asset" image ---

        Asset::firstOrCreate( ['asset_tag' => 'ASSET001'], [
                'serial' => 'SN001', 'model_id' => $dellLatitudeModel->id, 'user_id' => null, 'status' => 'Available',
                'purchase_date' => now()->subMonths(10), 'purchase_cost' => 1800.00, 'checked_out_at' => null,
                'notes' => 'Available for assignment.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'ASSET002'], [
                'serial' => 'SN002', 'model_id' => $dellUltraSharpMonitorModel->id, 'user_id' => $regularUser->id,
                'status' => 'Assigned', 'purchase_date' => now()->subMonths(9), 'purchase_cost' => 450.00,
                'checked_out_at' => now()->subMonths(3), 'notes' => 'Assigned for design work.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'ASSET003'], [
                'serial' => 'SN003', 'model_id' => $logitechMXKeysModel->id, 'user_id' => null, 'status' => 'Available',
                'purchase_date' => now()->subMonths(2), 'purchase_cost' => 120.00, 'notes' => 'Available in inventory.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'ASSET004'], [
                'serial' => 'SN004', 'model_id' => $logitechMXMaster3Model->id, 'user_id' => $adminUser->id,
                'status' => 'Assigned', 'purchase_date' => now()->subMonths(5), 'purchase_cost' => 99.99,
                'checked_out_at' => now()->subMonths(1), 'notes' => 'Assigned to admin for testing.',
            ]
        );

        // --- Other Assets (from previous seeders, ensure unique tags/serials) ---
        Asset::firstOrCreate( ['asset_tag' => 'ITAM-LAP-001'], [
                'serial' => 'OLDMAC001', 'model_id' => $macbookModel->id, 'user_id' => $regularUser->id,
                'status' => 'Assigned', 'purchase_date' => '2023-01-15 00:00:00', 'purchase_cost' => 2500.00,
                'checked_out_at' => '2023-01-15 00:00:00', 'notes' => 'Assigned to Regular User for daily work.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'ITAM-MON-005'], [
                'serial' => 'OLDMON005', 'model_id' => $dellUltraSharpMonitorModel->id, 'user_id' => $regularUser->id,
                'status' => 'Assigned', 'purchase_date' => now()->subMonths(9), 'purchase_cost' => 450.00,
                'checked_out_at' => '2023-02-20 00:00:00', 'notes' => 'Assigned with MacBook Pro.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'MN001'], [
                'serial' => 'SNASSET001', 'model_id' => $hpMonitorModel->id, 'status' => 'Available',
                'purchase_date' => now()->subMonths(3), 'purchase_cost' => 300.00, 'notes' => 'Available in inventory.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'LT003'], [
                'serial' => 'SNASSET003', 'model_id' => $macbookModel->id, 'status' => 'Available',
                'purchase_date' => now()->subMonths(1), 'purchase_cost' => 2600.00, 'notes' => 'New MacBook, ready for assignment.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'LT004'], [
                'serial' => 'SNASSET004', 'model_id' => $dellLatitudeModel->id, 'status' => 'Available',
                'purchase_date' => now()->subMonths(1), 'purchase_cost' => 1900.00, 'notes' => 'New Dell laptop, ready for assignment.',
            ]
        );
        Asset::firstOrCreate( ['asset_tag' => 'IPAD001'], [
                'serial' => 'SNASSET005', 'model_id' => $ipadModel->id, 'status' => 'Available',
                'purchase_date' => now()->subMonths(2), 'purchase_cost' => 1200.00, 'notes' => 'iPad Pro, available.',
            ]
        );

        $this->command->info('Assets seeded!');
    }
}