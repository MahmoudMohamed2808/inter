<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum PaymentMethodType: string implements HasColor, HasIcon, HasLabel
{
    case Cash = 'cash';
    case Card = 'card';
    case Wallet = 'wallet';
    case StoreCredit = 'store_credit';
    case Credit = 'credit';
    case Online = 'online';
    case BankTransfer = 'bank_transfer';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Cash => __('enums.payment_method_type.cash'),
            self::Card => __('enums.payment_method_type.card'),
            self::Wallet => __('enums.payment_method_type.wallet'),
            self::StoreCredit => __('enums.payment_method_type.store_credit'),
            self::Credit => __('enums.payment_method_type.credit'),
            self::Online => __('enums.payment_method_type.online'),
            self::BankTransfer => __('enums.payment_method_type.bank_transfer'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Cash => 'success',
            self::Card => 'info',
            self::Wallet => 'primary',
            self::StoreCredit => 'warning',
            self::Credit => 'danger',
            self::Online => 'info',
            self::BankTransfer => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Cash => 'heroicon-m-banknotes',
            self::Card => 'heroicon-m-credit-card',
            self::Wallet => 'heroicon-m-wallet',
            self::StoreCredit => 'heroicon-m-ticket',
            self::Credit => 'heroicon-m-clock',
            self::Online => 'heroicon-m-globe-alt',
            self::BankTransfer => 'heroicon-m-building-library',
        };
    }
}
