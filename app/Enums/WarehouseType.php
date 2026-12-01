<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum WarehouseType: string implements HasColor, HasIcon, HasLabel
{
    case Main = 'main';
    case Branch = 'branch';
    case Online = 'online';
    case Damaged = 'damaged';
    case Transit = 'transit';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Main => __('enums.warehouse_type.main'),
            self::Branch => __('enums.warehouse_type.branch'),
            self::Online => __('enums.warehouse_type.online'),
            self::Damaged => __('enums.warehouse_type.damaged'),
            self::Transit => __('enums.warehouse_type.transit'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Main => 'primary',
            self::Branch => 'gray',
            self::Online => 'info',
            self::Damaged => 'danger',
            self::Transit => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Main => 'heroicon-m-building-office',
            self::Branch => 'heroicon-m-home-modern',
            self::Online => 'heroicon-m-globe-alt',
            self::Damaged => 'heroicon-m-exclamation-triangle',
            self::Transit => 'heroicon-m-truck',
        };
    }
}
