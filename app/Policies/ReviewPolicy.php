<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

/**
 * Ulasan hanya bisa diubah/dihapus oleh murid yang menulisnya.
 * Syarat menulis ulasan (booking selesai, belum pernah diulas) dicek di controller.
 */
class ReviewPolicy
{
    public function update(User $user, Review $review): bool
    {
        return $user->isStudent() && $review->student_id === $user->id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $this->update($user, $review);
    }
}
