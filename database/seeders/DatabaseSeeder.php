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
        $this->call([
            RolePermissionSeeder::class,
            BranchWarehouseSeeder::class,
            PaymentMethodSeeder::class,
            DocumentSequenceSeeder::class,
            SettingSeeder::class,
            FeatureFlagSeeder::class,
            DemoAdminSeeder::class,
        ]);
    }
}
