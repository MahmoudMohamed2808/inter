<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $user = User::query()->firstOrCreate(
            ['email' => 'owner@example.com'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
                'branch_id' => Branch::query()->value('id'),
            ],
        );

        $owner = Role::findByName('owner', 'web');
        $user->syncRoles([$owner]);
    }
}
