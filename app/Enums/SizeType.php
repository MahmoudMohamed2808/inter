<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum SizeType: string implements HasColor, HasIcon, HasLabel
{
    case Letter = 'letter';
    case Numeric = 'numeric';
    case Shoe = 'shoe';
    case Kids = 'kids';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Letter => __('enums.size_type.letter'),
            self::Numeric => __('enums.size_type.numeric'),
            self::Shoe => __('enums.size_type.shoe'),
            self::Kids => __('enums.size_type.kids'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'gray';
    }

    public function getIcon(): ?string
    {
        return null;
    }
}
