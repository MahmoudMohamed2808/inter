<?php

use App\Enums\PaymentMethodType;
use App\Enums\WarehouseType;
use App\Models\Branch;
use App\Models\DocumentSequence;
use App\Models\FeatureFlag;
use App\Models\PaymentMethod;
use App\Models\Setting;
use App\Models\User;
use App\Models\Warehouse;

it('casts branch and warehouse flags', function () {
    $branch = Branch::factory()->create(['is_active' => true]);

    expect($branch->is_active)->toBeTrue();
    expect(Branch::query()->active()->count())->toBe(1);

    $warehouse = Warehouse::factory()->create([
        'branch_id' => $branch->id,
        'type' => WarehouseType::Branch,
    ]);

    expect($warehouse->type)->toBe(WarehouseType::Branch);
    expect($warehouse->branch->is($branch))->toBeTrue();
    expect(Warehouse::query()->sellable()->count())->toBe(1);
});

it('exposes warehouse scopes', function () {
    $branch = Branch::factory()->create();

    Warehouse::factory()->main()->create(['is_active' => true]);
    Warehouse::factory()->online()->create(['is_active' => true]);
    Warehouse::factory()->damaged()->create(['is_active' => false]);
    Warehouse::factory()->create(['branch_id' => $branch->id, 'is_active' => true]);

    expect(Warehouse::query()->central()->count())->toBe(1);
    expect(Warehouse::query()->online()->count())->toBe(1);
    expect(Warehouse::query()->damaged()->count())->toBe(1);
    expect(Warehouse::query()->active()->count())->toBe(3);
});

it('casts payment method types and exposes is_cash', function () {
    $cash = PaymentMethod::factory()->cash()->create();
    $card = PaymentMethod::factory()->create(['type' => PaymentMethodType::Card]);

    expect($cash->type)->toBe(PaymentMethodType::Cash);
    expect($cash->is_cash)->toBeTrue();
    expect($card->is_cash)->toBeFalse();
    expect(PaymentMethod::query()->active()->count())->toBe(2);
});

it('casts settings values to arrays', function () {
    $setting = Setting::factory()->create([
        'group' => 'tax',
        'key' => 'enabled',
        'value' => true,
    ]);

    expect($setting->fresh()->value)->toBeTrue();
});

it('only treats enabled non-expired flags as enabled', function () {
    FeatureFlag::factory()->create(['is_enabled' => true]);
    FeatureFlag::factory()->create(['is_enabled' => true, 'expires_at' => now()->subDay()]);
    FeatureFlag::factory()->create(['is_enabled' => true, 'expires_at' => now()->addDay()]);
    FeatureFlag::factory()->create(['is_enabled' => false]);

    expect(FeatureFlag::query()->enabled()->count())->toBe(2);
});

it('casts document sequence counters', function () {
    $sequence = DocumentSequence::factory()->create(['reset_yearly' => true]);

    expect($sequence->reset_yearly)->toBeTrue();
    expect($sequence->next_number)->toBe(1);
    expect($sequence->padding)->toBe(6);
});

it('casts user active flag and links a branch', function () {
    $branch = Branch::factory()->create();
    $user = User::factory()->create(['branch_id' => $branch->id, 'is_active' => true]);

    expect($user->is_active)->toBeTrue();
    expect($user->branch->is($branch))->toBeTrue();
    expect(User::query()->active()->count())->toBe(1);
});
