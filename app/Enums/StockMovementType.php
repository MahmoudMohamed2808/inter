<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum StockMovementType: string implements HasColor, HasIcon, HasLabel
{
    case PurchaseReceipt = 'purchase_receipt';
    case Sale = 'sale';
    case SaleReturn = 'sale_return';
    case TransferOut = 'transfer_out';
    case TransferIn = 'transfer_in';
    case Adjustment = 'adjustment';
    case SupplierReturn = 'supplier_return';
    case Damage = 'damage';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PurchaseReceipt => __('enums.stock_movement_type.purchase_receipt'),
            self::Sale => __('enums.stock_movement_type.sale'),
            self::SaleReturn => __('enums.stock_movement_type.sale_return'),
            self::TransferOut => __('enums.stock_movement_type.transfer_out'),
            self::TransferIn => __('enums.stock_movement_type.transfer_in'),
            self::Adjustment => __('enums.stock_movement_type.adjustment'),
            self::SupplierReturn => __('enums.stock_movement_type.supplier_return'),
            self::Damage => __('enums.stock_movement_type.damage'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PurchaseReceipt => 'success',
            self::Sale => 'primary',
            self::SaleReturn => 'warning',
            self::TransferOut => 'info',
            self::TransferIn => 'info',
            self::Adjustment => 'gray',
            self::SupplierReturn => 'danger',
            self::Damage => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return null;
    }
}
