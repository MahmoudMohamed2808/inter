<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum BarcodeType: string implements HasColor, HasIcon, HasLabel
{
    case Internal = 'internal';
    case Supplier = 'supplier';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Internal => __('enums.barcode_type.internal'),
            self::Supplier => __('enums.barcode_type.supplier'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Internal => 'primary',
            self::Supplier => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Internal => 'heroicon-m-qr-code',
            self::Supplier => 'heroicon-m-barcode',
        };
    }
}
