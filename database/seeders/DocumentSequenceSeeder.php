<?php

namespace Database\Seeders;

use App\Models\DocumentSequence;
use Illuminate\Database\Seeder;

class DocumentSequenceSeeder extends Seeder
{
    /**
     * Document types from docs/services.md with their default prefixes.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'purchase_request' => 'PR',
        'purchase_order' => 'PO',
        'goods_receipt' => 'GRN',
        'supplier_invoice' => 'SI',
        'supplier_payment' => 'SP',
        'supplier_return' => 'SRT',
        'stock_transfer' => 'TRF',
        'stock_count' => 'SC',
        'sale' => 'INV',
        'sale_return' => 'RET',
        'order' => 'ORD',
        'customer_payment' => 'CP',
    ];

    public function run(): void
    {
        foreach (self::TYPES as $type => $prefix) {
            DocumentSequence::query()->updateOrCreate(
                [
                    'type' => $type,
                    'branch_id' => null,
                    'year' => null,
                ],
                [
                    'prefix' => $prefix,
                    'next_number' => 1,
                    'padding' => 6,
                    'reset_yearly' => false,
                ],
            );
        }
    }
}
