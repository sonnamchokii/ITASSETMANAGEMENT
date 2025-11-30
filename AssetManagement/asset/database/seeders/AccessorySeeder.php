<?php

namespace Database\Seeders;

use App\Models\Accessory;
use App\Models\User;
use App\Models\AssetModel;
use Illuminate\Database\Seeder;

class AccessorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regularUser = User::where('email', 'user@example.com')->first();
        $adminUser = User::where('email', 'admin.jnec@rub.edu.bt')->first();

        // Ensure AssetModels exist for accessories, using firstOrCreate for idempotency
        $logitechMouseModel = AssetModel::firstOrCreate(['name' => 'Logitech MX Master 3S']);
        $dellKeyboardModel = AssetModel::firstOrCreate(['name' => 'Dell KB216 Keyboard']);
        $samsungMonitorModel = AssetModel::firstOrCreate(['name' => 'Samsung S27AM500 Smart Monitor']);
        $logitechWirelessKeyboardModel = AssetModel::firstOrCreate(['name' => 'Logitech Wireless Keyboard Model']);

        // Seed specific accessories, using firstOrCreate for idempotency
        Accessory::firstOrCreate( ['serial' => 'MXM3S001'], [
                'name' => 'Logitech MX Master 3S Mouse', 'tag' => 'ACC001', 'model_id' => $logitechMouseModel->id,
                'user_id' => $regularUser->id, 'status' => 'Assigned', 'purchase_date' => now()->subMonths(6),
                'purchase_cost' => 99.99, 'notes' => 'Assigned with laptop LT001.', 'checked_out_at' => now()->subMonths(5)->subDays(10),
            ]
        );
        Accessory::firstOrCreate( ['serial' => 'DELKB216-001'], [
                'name' => 'Dell Standard Keyboard', 'tag' => 'ACC002', 'model_id' => $dellKeyboardModel->id,
                'user_id' => null, 'status' => 'Available', 'purchase_date' => now()->subMonths(3),
                'purchase_cost' => 25.00, 'notes' => 'New stock.', 'checked_out_at' => null,
            ]
        );
        Accessory::firstOrCreate( ['serial' => 'SS27AM500-A'], [
                'name' => 'Samsung Smart Monitor', 'tag' => 'ACC003', 'model_id' => $samsungMonitorModel->id,
                'user_id' => $adminUser->id, 'status' => 'Assigned', 'purchase_date' => now()->subMonths(1),
                'purchase_cost' => 299.00, 'notes' => 'Assigned to admin for office use.', 'checked_out_at' => now()->subMonths(1)->subDays(5),
            ]
        );
        Accessory::firstOrCreate( ['serial' => 'LOGIKB001'], [
                'name' => 'Logitech Wireless Keyboard', 'tag' => null, 'model_id' => $logitechWirelessKeyboardModel->id,
                'user_id' => $regularUser->id, 'status' => 'Assigned', 'purchase_date' => now()->subMonths(8),
                'purchase_cost' => 79.99, 'notes' => 'Assigned to regular user as per request.',
                'checked_out_at' => '2023-03-10 00:00:00',
            ]
        );

        $this->command->info('Accessories seeded!');
    }
}