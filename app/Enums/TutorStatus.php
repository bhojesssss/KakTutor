<?php

namespace App\Enums;

enum TutorStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.tutor_status.'.$this->value);
    }

    /** Kelas CSS badge untuk status ini. */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-soft-accent',
            self::Approved => 'badge-soft',
            self::Rejected => 'badge-soft-danger',
        };
    }
}
