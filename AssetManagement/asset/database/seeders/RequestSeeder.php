<?php

namespace Database\Seeders;

use App\Models\Request as AssetRequest;
use App\Models\AssetModel;
use App\Models\User;
use App\Models\Asset;
use App\Models\Accessory; // NEW: Import Accessory model
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // Add this line

class RequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Request::unguard();
        \App\Models\Request::flushEventListeners();

        // --- ADD THESE DIAGNOSTIC LINES ---
        $this->command->info('--- Diagnosing RequestSeeder ---');
        $this->command->info('Columns for requests table:');
        $this->command->info(json_encode(Schema::getColumnListing('requests'))); // Dump columns
        $this->command->info('Request Model $fillable: ' . json_encode((new AssetRequest())->getFillable()));
        $this->command->info('--------------------------------');
        // ----------------------------------

        $regularUser = User::where('email', 'user@example.com')->first();
        $macbookModel = AssetModel::where('name', 'MacBook Pro 14-inch M2')->first();
        $dellModel = AssetModel::where('name', 'Dell Latitude 7420')->first();
        $ipadModel = AssetModel::where('name', 'iPad Pro 12.9-inch (6th Gen)')->first();
        $logitechMouseModel = AssetModel::where('name', 'Logitech MX Master 3S')->first(); // NEW: Accessory Model

        // Ensure Dell Latitude Asset exists for the fulfilled request example
        $dellAsset = Asset::where('asset_tag', 'SNDELL001')->first();
        if (!$dellAsset && $dellModel) {
            $dellAsset = Asset::firstOrCreate(
                ['asset_tag' => 'SNDELL001'],
                [
                    'serial' => 'SNDELL001',
                    'model_id' => $dellModel->id,
                    'status' => 'Available',
                    'purchase_date' => now()->subMonths(6),
                    'purchase_cost' => 1200.00,
                    'notes' => 'Seeded asset for request fulfillment example.'
                ]
            );
        }

        // NEW: Ensure Logitech MX Master 3S Accessory exists for the fulfilled accessory request example
        $logitechMouseAccessory = Accessory::where('serial', 'MXM3S-002-REQ')->first();
        if (!$logitechMouseAccessory && $logitechMouseModel) {
            $logitechMouseAccessory = Accessory::firstOrCreate(
                ['serial' => 'MXM3S-002-REQ'],
                [
                    'name' => 'Logitech MX Master 3S Mouse',
                    'tag' => 'ACC-REQ-002',
                    'model_id' => $logitechMouseModel->id,
                    'status' => 'Available',
                    'purchase_date' => now()->subMonths(3),
                    'purchase_cost' => 89.99,
                    'notes' => 'Seeded accessory for request fulfillment example.'
                ]
            );
        }

        // Pending General Asset Request
        if ($regularUser && $macbookModel) {
            AssetRequest::firstOrCreate(
                ['user_id' => $regularUser->id, 'asset_model_id' => $macbookModel->id, 'status' => 'Pending', 'type' => 'General', 'justification' => 'Need a high-performance laptop for a new software development project. Current machine is too slow.'],
                [
                    'needed_by_date' => now()->addWeeks(2),
                    'admin_notes' => null,
                ]
            );
        }

        // Fulfilled General Asset Request
        if ($regularUser && $dellModel && $dellAsset) {
            // Ensure the asset is set as assigned and to the user before linking as fulfilled
            $dellAsset->update([
                'user_id' => $regularUser->id,
                'status' => 'Assigned',
                'checked_out_at' => now()->subMonths(1),
            ]);

            AssetRequest::firstOrCreate(
                ['user_id' => $regularUser->id, 'asset_model_id' => $dellModel->id, 'status' => 'Fulfilled', 'type' => 'General', 'justification' => 'Replacement for a broken Dell laptop. Urgent need for daily tasks.', 'fulfilled_asset_id' => $dellAsset->id],
                [
                    'needed_by_date' => now()->subMonths(1),
                    'admin_notes' => 'Approved and assigned Dell Latitude SN: SNDELL001.',
                ]
            );
        }

        // NEW: Fulfilled General Accessory Request
        if ($regularUser && $logitechMouseModel && $logitechMouseAccessory) {
            // Ensure the accessory is set as assigned to the user
            $logitechMouseAccessory->update([
                'user_id' => $regularUser->id,
                'status' => 'Assigned',
                'checked_out_at' => now()->subWeeks(3),
            ]);

            AssetRequest::firstOrCreate(
                ['user_id' => $regularUser->id, 'asset_model_id' => $logitechMouseModel->id, 'status' => 'Fulfilled', 'type' => 'General', 'justification' => 'Need a new mouse for ergonomic reasons, old one causes wrist strain.', 'assigned_accessory_id' => $logitechMouseAccessory->id],
                [
                    'needed_by_date' => now()->subWeeks(3)->addDays(5),
                    'admin_notes' => 'Approved and assigned Logitech MX Master 3S. User has been notified.',
                ]
            );
        }

        // Denied General Request
        if ($regularUser && $ipadModel) {
            AssetRequest::firstOrCreate(
                ['user_id' => $regularUser->id, 'asset_model_id' => $ipadModel->id, 'status' => 'Denied', 'type' => 'General', 'justification' => 'Requesting an iPad Pro for digital note-taking and presentation during meetings.'],
                [
                    'needed_by_date' => now()->addMonth(),
                    'admin_notes' => 'Budget constraints for tablets this quarter. Please re-apply next quarter.',
                ]
            );
        }

        // Example for a Specific Asset Request (pending)
        $specificAsset = Asset::where('asset_tag', 'LT004')->first();
        if ($regularUser && $specificAsset && $specificAsset->status === 'Available') {
             AssetRequest::firstOrCreate(
                ['user_id' => $regularUser->id, 'asset_id' => $specificAsset->id, 'status' => 'Pending', 'type' => 'Specific', 'justification' => 'I specifically need this asset for a short-term project due to its unique configuration.'],
                [
                    'asset_model_id' => $specificAsset->model_id,
                    'needed_by_date' => now()->addWeeks(1),
                    'admin_notes' => null,
                ]
            );
        }

        $this->command->info('Asset and Accessory requests seeded!');

        \App\Models\Request::reguard();
        \App\Models\Request::flushEventListeners();
    }
}