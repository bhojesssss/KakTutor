<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.payment_status.'.$this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-soft-info',
            self::Verified => 'badge-soft-success',
            self::Rejected => 'badge-soft-danger',
        };
    }
}
