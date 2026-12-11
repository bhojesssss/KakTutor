<?php

namespace App\Enums;

enum TeachingMode: string
{
    case Online = 'online';
    case Offline = 'offline';
    case Both = 'both';

    public function label(): string
    {
        return __('enums.teaching_mode.'.$this->value);
    }

    public function icon(): string
    {
        return match ($this) {
            self::Online => 'camera-video',
            self::Offline => 'geo-alt',
            self::Both => 'arrow-left-right',
        };
    }

    /** Apakah mode ini bisa dipakai untuk sesi dengan mode tertentu (online/offline). */
    public function supports(string $mode): bool
    {
        return $this === self::Both || $this->value === $mode;
    }
}
