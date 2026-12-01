<?php

namespace Database\Seeders;

use App\Enums\WarehouseType;
use App\Models\Branch;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class BranchWarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::query()->firstOrCreate(
            ['code' => 'CAI-001'],
            [
                'name' => 'Main Branch',
                'city' => 'Cairo',
                'is_active' => true,
            ],
        );

        Warehouse::query()->updateOrCreate(
            ['code' => 'MAIN'],
            [
                'branch_id' => null,
                'name' => 'Main Warehouse',
                'type' => WarehouseType::Main,
                'is_sellable' => true,
                'is_online' => false,
                'is_active' => true,
            ],
        );

        Warehouse::query()->updateOrCreate(
            ['code' => 'CAI-001-WH'],
            [
                'branch_id' => $branch->id,
                'name' => 'Main Branch Warehouse',
                'type' => WarehouseType::Branch,
                'is_sellable' => true,
                'is_online' => false,
                'is_active' => true,
            ],
        );
    }
}
