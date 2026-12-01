<?php

use App\Models\Branch;
use App\Models\DocumentSequence;
use App\Models\FeatureFlag;
use App\Models\PaymentMethod;
use App\Models\Setting;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoAdminSeeder;
use Database\Seeders\DocumentSequenceSeeder;
use Database\Seeders\FeatureFlagSeeder;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('seeds the foundation data', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Role::pluck('name')->all())->toContain(
        'owner', 'branch_manager', 'cashier', 'warehouse_keeper', 'accountant',
    );

    expect(PaymentMethod::query()->pluck('code')->all())
        ->toEqualCanonicalizing(['cash', 'card', 'wallet', 'store_credit', 'credit', 'cod', 'online']);

    expect(Branch::query()->where('code', 'CAI-001')->exists())->toBeTrue();
    expect(Warehouse::query()->where('code', 'MAIN')->exists())->toBeTrue();
    expect(Warehouse::query()->where('code', 'CAI-001-WH')->exists())->toBeTrue();

    expect(DocumentSequence::query()->count())->toBe(count(DocumentSequenceSeeder::TYPES));

    expect(Setting::query()->where('group', 'company')->where('key', 'currency')->first()?->value)
        ->toBe('EGP');

    expect(FeatureFlag::query()->where('is_enabled', true)->exists())->toBeFalse();
});

it('grants every permission to the owner role', function () {
    $this->seed(DatabaseSeeder::class);

    $owner = Role::findByName('owner', 'web');

    expect($owner->permissions)->toHaveCount(Permission::query()->count());
    expect(Permission::query()->count())->toBeGreaterThan(0);
});

it('assigns the owner role to the demo admin outside production', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::query()->where('email', 'owner@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->hasRole('owner'))->toBeTrue();
});

it('is idempotent when seeded twice', function () {
    $this->seed(DatabaseSeeder::class);

    $counts = [
        'roles' => Role::query()->count(),
        'permissions' => Permission::query()->count(),
        'payment_methods' => PaymentMethod::query()->count(),
        'branches' => Branch::query()->count(),
        'warehouses' => Warehouse::query()->count(),
        'sequences' => DocumentSequence::query()->count(),
        'settings' => Setting::query()->count(),
        'flags' => FeatureFlag::query()->count(),
        'users' => User::query()->count(),
    ];

    $this->seed(DatabaseSeeder::class);

    expect([
        'roles' => Role::query()->count(),
        'permissions' => Permission::query()->count(),
        'payment_methods' => PaymentMethod::query()->count(),
        'branches' => Branch::query()->count(),
        'warehouses' => Warehouse::query()->count(),
        'sequences' => DocumentSequence::query()->count(),
        'settings' => Setting::query()->count(),
        'flags' => FeatureFlag::query()->count(),
        'users' => User::query()->count(),
    ])->toBe($counts);
});

it('does not create the demo admin in production', function () {
    $this->seed(RolePermissionSeeder::class);

    $this->app['env'] = 'production';

    (new DemoAdminSeeder)->run();

    expect(User::query()->where('email', 'owner@example.com')->exists())->toBeFalse();
});

it('seeds feature flags disabled with the documented keys', function () {
    $this->seed(FeatureFlagSeeder::class);

    expect(FeatureFlag::query()->pluck('key')->all())
        ->toEqualCanonicalizing(array_keys(FeatureFlagSeeder::FLAGS));

    expect(FeatureFlag::query()->enabled()->count())->toBe(0);
});
