<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

/**
 * Tutor hanya boleh mengubah / menghapus slot jadwal miliknya sendiri.
 * (Ditemukan otomatis oleh Laravel karena namanya SchedulePolicy untuk model Schedule.)
 */
class SchedulePolicy
{
    public function update(User $user, Schedule $schedule): bool
    {
        return $this->owns($user, $schedule);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->owns($user, $schedule);
    }

    private function owns(User $user, Schedule $schedule): bool
    {
        return $user->isTutor() && $schedule->tutor_profile_id === $user->tutorProfile?->id;
    }
}
