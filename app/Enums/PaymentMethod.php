<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BankTransfer = 'bank_transfer';
    case Ewallet = 'ewallet';

    public function label(): string
    {
        return __('enums.payment_method.'.$this->value);
    }

    public function icon(): string
    {
        return match ($this) {
            self::BankTransfer => 'bank',
            self::Ewallet => 'phone',
        };
    }
}
