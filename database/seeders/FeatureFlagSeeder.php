<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class FeatureFlagSeeder extends Seeder
{
    /**
     * Add-on flags, disabled by default.
     *
     * @var array<string, string>
     */
    public const FLAGS = [
        'offline_pos' => 'Offline POS',
        'loyalty' => 'Loyalty program',
        'fifo_costing' => 'FIFO costing',
        'landed_cost' => 'Landed cost',
        'payment_gateways' => 'Payment gateways',
        'advanced_promotions' => 'Advanced promotions',
    ];

    public function run(): void
    {
        foreach (self::FLAGS as $key => $name) {
            FeatureFlag::query()->updateOrCreate(
                ['key' => $key],
                [
                    'name' => $name,
                    'is_enabled' => false,
                ],
            );
        }
    }
}
