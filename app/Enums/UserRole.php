<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Tutor = 'tutor';
    case Student = 'student';

    /**
     * Nama role yang sudah diterjemahkan sesuai bahasa aktif.
     */
    public function label(): string
    {
        return __('app.roles.'.$this->value);
    }

    /**
     * Nama route dashboard untuk role ini.
     */
    public function dashboardRoute(): string
    {
        return $this->value.'.dashboard';
    }

    /**
     * Role yang boleh dipilih sendiri saat register (admin tidak).
     *
     * @return list<string>
     */
    public static function registrable(): array
    {
        return [self::Student->value, self::Tutor->value];
    }
}
