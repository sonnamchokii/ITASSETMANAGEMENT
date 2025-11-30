<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // This is the CRITICAL order. AdminUserSeeder MUST run first.
        $this->call([
            AdminUserSeeder::class,
            AssetModelSeeder::class,
            AssetSeeder::class,
            AccessorySeeder::class,
            RequestSeeder::class,
        ]);
    }
}