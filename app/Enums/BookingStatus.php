<?php

namespace App\Enums;

/**
 * Alur status booking:
 * pending_payment -> waiting_verification -> confirmed -> completed
 * (pending_payment / waiting_verification bisa -> cancelled)
 */
enum BookingStatus: string
{
    case PendingPayment = 'pending_payment';
    case WaitingVerification = 'waiting_verification';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('enums.booking_status.'.$this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PendingPayment => 'badge-soft-accent',
            self::WaitingVerification => 'badge-soft-info',
            self::Confirmed => 'badge-soft',
            self::Completed => 'badge-soft-success',
            self::Cancelled => 'badge-soft-muted',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PendingPayment => 'wallet2',
            self::WaitingVerification => 'hourglass-split',
            self::Confirmed => 'calendar-check',
            self::Completed => 'check2-circle',
            self::Cancelled => 'x-circle',
        };
    }

    /** Status yang masih "aktif" (slot jadwal masih terkunci). */
    public static function active(): array
    {
        return [self::PendingPayment, self::WaitingVerification, self::Confirmed];
    }
}
