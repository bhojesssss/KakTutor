<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Ulasan yang diterima tutor: ringkasan rating + daftar ulasan (bisa disaring per bintang).
 */
class ReviewController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        if (! $profile) {
            return redirect()->route('tutor.profile.edit')->with('warning', __('tutor_profile.flash.need_profile'));
        }

        $rating = (int) $request->query('rating');
        $rating = $rating >= 1 && $rating <= 5 ? $rating : null;

        $distribution = $profile->ratingDistribution();
        $count = array_sum($distribution);
        $average = $count ? $profile->reviews()->avg('rating') : null;

        $reviews = $profile->reviews()
            ->with(['student:id,name,avatar', 'booking:id,code,subject_id,session_count', 'booking.subject:id,name'])
            ->when($rating, fn ($q, $stars) => $q->where('rating', $stars))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tutor.reviews.index', compact('reviews', 'distribution', 'count', 'average', 'rating'));
    }
}
