<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * The roles required by the ERP, keyed by their machine name.
     *
     * @var array<string, string>
     */
    public const ROLES = [
        'owner' => 'Owner',
        'branch_manager' => 'Branch Manager',
        'cashier' => 'Cashier',
        'warehouse_keeper' => 'Warehouse Keeper',
        'accountant' => 'Accountant',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLES as $name => $label) {
            Role::findOrCreate($name, 'web');
        }

        Artisan::call('shield:generate', [
            '--all' => true,
            '--panel' => 'admin',
            '--option' => 'permissions',
            '--no-interaction' => true,
        ]);

        $owner = Role::findByName('owner', 'web');
        $owner->syncPermissions(Permission::all());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
