<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Default settings with Egypt-market values.
     *
     * @var array<string, array<string, mixed>>
     */
    public const SETTINGS = [
        'company' => [
            'name' => 'My Clothing Store',
            'legal_name' => null,
            'tax_number' => null,
            'phone' => null,
            'address' => null,
            'currency' => 'EGP',
            'language' => 'ar',
            'invoice_footer' => null,
        ],
        'inventory' => [
            'allow_negative_stock' => false,
            'reservation_expiry_minutes' => 30,
            'online_safety_buffer' => 0,
            'transfer_approval_required' => true,
            'low_stock_notification' => true,
        ],
        'returns' => [
            'window_days' => 14,
            'invoice_required' => true,
            'refund_methods' => ['cash', 'store_credit'],
            'approval_threshold' => 1000,
            'allow_exchange' => true,
        ],
        'pos' => [
            'require_customer' => false,
            'allow_manual_discount' => true,
            'max_manual_discount_percent' => 10,
            'default_payment_method' => 'cash',
            'receipt_printer' => null,
            'receipt_copies' => 1,
        ],
        'receipt' => [
            'header' => null,
            'footer' => 'Thank you for shopping with us',
            'show_logo' => true,
            'show_tax_number' => true,
        ],
        'tax' => [
            'enabled' => true,
            'default_rate' => 14,
            'prices_include_tax' => true,
        ],
    ];

    public function run(): void
    {
        foreach (self::SETTINGS as $group => $settings) {
            foreach ($settings as $key => $value) {
                Setting::query()->updateOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['value' => $value],
                );
            }
        }
    }
}
