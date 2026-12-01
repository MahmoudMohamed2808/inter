<?php

use App\Filament\Admin\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Admin\Resources\Branches\BranchResource;
use App\Filament\Admin\Resources\Brands\BrandResource;
use App\Filament\Admin\Resources\Categories\CategoryResource;
use App\Filament\Admin\Resources\Colors\ColorResource;
use App\Filament\Admin\Resources\DocumentSequences\DocumentSequenceResource;
use App\Filament\Admin\Resources\FeatureFlags\FeatureFlagResource;
use App\Filament\Admin\Resources\PaymentMethods\PaymentMethodResource;
use App\Filament\Admin\Resources\Products\ProductResource;
use App\Filament\Admin\Resources\ProductVariants\ProductVariantResource;
use App\Filament\Admin\Resources\Roles\RoleResource;
use App\Filament\Admin\Resources\Seasons\SeasonResource;
use App\Filament\Admin\Resources\Sizes\SizeResource;
use App\Filament\Admin\Resources\Users\UserResource;
use App\Filament\Admin\Resources\VariantBarcodes\VariantBarcodeResource;
use App\Filament\Admin\Resources\Warehouses\WarehouseResource;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->owner = User::query()->where('email', 'owner@example.com')->firstOrFail();

    Filament::setCurrentPanel('admin');

    $this->actingAs($this->owner);
});

it('loads the admin dashboard', function () {
    $this->get('/admin')->assertOk();
});

it('loads every resource list page as the owner', function (string $resource) {
    $this->get($resource::getUrl('index'))->assertOk();
})->with([
    BranchResource::class,
    WarehouseResource::class,
    PaymentMethodResource::class,
    DocumentSequenceResource::class,
    FeatureFlagResource::class,
    CategoryResource::class,
    BrandResource::class,
    SeasonResource::class,
    ColorResource::class,
    SizeResource::class,
    ProductResource::class,
    ProductVariantResource::class,
    VariantBarcodeResource::class,
    UserResource::class,
    RoleResource::class,
    ActivityLogResource::class,
]);

it('keeps the activity log read only', function () {
    expect(ActivityLogResource::canCreate())->toBeFalse();
});
