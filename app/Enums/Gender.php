<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum Gender: string implements HasColor, HasIcon, HasLabel
{
    case Men = 'men';
    case Women = 'women';
    case Kids = 'kids';
    case Unisex = 'unisex';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Men => __('enums.gender.men'),
            self::Women => __('enums.gender.women'),
            self::Kids => __('enums.gender.kids'),
            self::Unisex => __('enums.gender.unisex'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Men => 'info',
            self::Women => 'pink',
            self::Kids => 'warning',
            self::Unisex => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return null;
    }
}
