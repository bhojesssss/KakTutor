<?php

namespace App\Support;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\TutorStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\TutorProfile;
use App\Models\User;

/**
 * Angka kecil di samping menu sidebar: hal yang perlu ditindaklanjuti user.
 * Kunci array = nama route menu.
 */
class SidebarBadges
{
    /** @return array<string, int> */
    public static function for(User $user): array
    {
        return match (true) {
            $user->isAdmin() => [
                'admin.tutors.index' => TutorProfile::where('status', TutorStatus::Pending)->count(),
                'admin.payments.index' => Payment::where('status', PaymentStatus::Pending)->count(),
            ],
            $user->isTutor() => [
                'tutor.bookings.index' => self::tutorActionCount($user),
            ],
            default => [
                'student.bookings.index' => $user->bookings()->where('status', BookingStatus::PendingPayment)->count(),
                'student.reviews.index' => $user->bookings()->awaitingReview()->count(),
            ],
        };
    }

    /** Booking terkonfirmasi yang belum punya link/lokasi, atau sudah bisa ditandai selesai. */
    public static function tutorActionCount(User $user): int
    {
        $profile = $user->tutorProfile;
        if (! $profile) {
            return 0;
        }

        return $profile->bookings()
            ->where('status', BookingStatus::Confirmed)
            ->with('schedules')
            ->get()
            ->filter(fn (Booking $b) => $b->canBeCompleted()
                || ($b->mode->value === 'online' ? ! $b->meeting_link : ! $b->meeting_location))
            ->count();
    }
}
