<?php

namespace Database\Seeders;

use App\Enums\PaymentMethodType;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * @var list<array{name: string, code: string, type: PaymentMethodType, opens_drawer: bool}>
     */
    private const METHODS = [
        ['name' => 'Cash', 'code' => 'cash', 'type' => PaymentMethodType::Cash, 'opens_drawer' => true],
        ['name' => 'Card', 'code' => 'card', 'type' => PaymentMethodType::Card, 'opens_drawer' => false],
        ['name' => 'Mobile wallet', 'code' => 'wallet', 'type' => PaymentMethodType::Wallet, 'opens_drawer' => false],
        ['name' => 'Store credit', 'code' => 'store_credit', 'type' => PaymentMethodType::StoreCredit, 'opens_drawer' => false],
        ['name' => 'Credit (on account)', 'code' => 'credit', 'type' => PaymentMethodType::Credit, 'opens_drawer' => false],
        ['name' => 'Cash on delivery', 'code' => 'cod', 'type' => PaymentMethodType::Cash, 'opens_drawer' => false],
        ['name' => 'Online', 'code' => 'online', 'type' => PaymentMethodType::Online, 'opens_drawer' => false],
    ];

    public function run(): void
    {
        foreach (self::METHODS as $index => $method) {
            PaymentMethod::query()->updateOrCreate(
                ['code' => $method['code']],
                [
                    'name' => $method['name'],
                    'type' => $method['type'],
                    'opens_drawer' => $method['opens_drawer'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }
}
