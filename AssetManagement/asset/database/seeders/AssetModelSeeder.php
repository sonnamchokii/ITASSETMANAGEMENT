<?php

namespace Database\Seeders;

use App\Models\AssetModel;
use Illuminate\Database\Seeder;

class AssetModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AssetModel::firstOrCreate(['name' => 'MacBook Pro 14-inch M2'], [
            'manufacturer' => 'Apple', 'category' => 'Laptop', 'is_requestable' => true, 'description' => 'High-performance laptop for professional use.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Dell Latitude 7420'], [
            'manufacturer' => 'Dell', 'category' => 'Laptop', 'is_requestable' => true, 'description' => 'Business-class laptop with robust security features.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Dell 24" UltraSharp'], [
            'manufacturer' => 'Dell', 'category' => 'Monitor', 'is_requestable' => false, 'description' => 'High-resolution monitor for detailed work.'
        ]);
        AssetModel::firstOrCreate(['name' => 'HP EliteDisplay E24 G4'], [
            'manufacturer' => 'HP', 'category' => 'Monitor', 'is_requestable' => false, 'description' => 'Ergonomic 24-inch business monitor.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Logitech MX Keys'], [
            'manufacturer' => 'Logitech', 'category' => 'Keyboard', 'is_requestable' => true, 'description' => 'Advanced wireless illuminated keyboard.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Logitech MX Master 3'], [
            'manufacturer' => 'Logitech', 'category' => 'Mouse', 'is_requestable' => false, 'description' => 'Advanced wireless mouse for power users.'
        ]);
        AssetModel::firstOrCreate(['name' => 'iPad Pro 12.9-inch (6th Gen)'], [
            'manufacturer' => 'Apple', 'category' => 'Tablet', 'is_requestable' => true, 'description' => 'Powerful tablet with M2 chip.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Logitech MX Master 3S'], [
            'manufacturer' => 'Logitech', 'category' => 'Mouse', 'is_requestable' => true, 'description' => 'Premium wireless mouse, quiet clicks.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Dell KB216 Keyboard'], [
            'manufacturer' => 'Dell', 'category' => 'Keyboard', 'is_requestable' => false, 'description' => 'Standard USB keyboard.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Samsung S27AM500 Smart Monitor'], [
            'manufacturer' => 'Samsung', 'category' => 'Monitor', 'is_requestable' => false, 'description' => '27-inch Smart Monitor with streaming apps.'
        ]);
        AssetModel::firstOrCreate(['name' => 'Logitech Wireless Keyboard Model'], [
            'manufacturer' => 'Logitech', 'category' => 'Keyboard', 'is_requestable' => true, 'description' => 'Basic wireless keyboard.'
        ]);

        $this->command->info('Asset models seeded!');
    }
}