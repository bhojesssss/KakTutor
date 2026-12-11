<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

/**
 * Hak akses booking. Policy hanya mengecek "milik siapa";
 * aturan status (misal: hanya bisa batal saat menunggu bayar) dicek di controller
 * supaya user mendapat pesan yang jelas, bukan halaman 403.
 */
class BookingPolicy
{
    /** Murid pemilik, tutor yang dibooking, dan admin. */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $this->isOwner($user, $booking) || $this->isTutorOf($user, $booking);
    }

    /** Upload bukti bayar: hanya murid pemilik. */
    public function pay(User $user, Booking $booking): bool
    {
        return $this->isOwner($user, $booking);
    }

    /** Batalkan: murid pemilik atau admin. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $this->isOwner($user, $booking);
    }

    /** Tulis ulasan: hanya murid pemilik. */
    public function review(User $user, Booking $booking): bool
    {
        return $this->isOwner($user, $booking);
    }

    /** Isi link meeting & tandai selesai: hanya tutor yang dibooking. */
    public function manage(User $user, Booking $booking): bool
    {
        return $this->isTutorOf($user, $booking);
    }

    private function isOwner(User $user, Booking $booking): bool
    {
        return $user->isStudent() && $booking->student_id === $user->id;
    }

    private function isTutorOf(User $user, Booking $booking): bool
    {
        return $user->isTutor() && $booking->tutor_profile_id === $user->tutorProfile?->id;
    }
}
