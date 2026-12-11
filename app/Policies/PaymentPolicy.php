<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /** Bukti bayar hanya boleh dilihat admin dan murid yang mengunggahnya (bukan tutor). */
    public function viewProof(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || ($user->isStudent() && $payment->booking->student_id === $user->id);
    }
}
