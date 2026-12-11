<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\BookingStatus;
use App\Enums\TutorStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $hasSlots = $profile?->schedules()->exists() ?? false;

        // Langkah onboarding: status 'done' mengikuti progres tutor yang sebenarnya.
        $steps = [
            ['key' => 'account', 'done' => true],
            ['key' => 'profile', 'done' => $profile !== null, 'route' => 'tutor.profile.edit'],
            ['key' => 'approval', 'done' => $profile?->isApproved() ?? false, 'status' => $profile?->status],
            ['key' => 'slots', 'done' => $hasSlots, 'route' => 'tutor.schedules.create', 'locked' => ! ($profile?->isApproved() ?? false)],
        ];
        $isActive = collect($steps)->every('done');

        $stats = null;
        $upcoming = collect();
        $latestReviews = collect();

        if ($profile?->isApproved()) {
            $profile->loadAvg('reviews', 'rating')->loadCount('reviews');
            $completed = $profile->bookings()->where('status', BookingStatus::Completed);

            $stats = [
                'open_slots' => $profile->schedules()->available()->count(),
                'upcoming_sessions' => $profile->schedules()->upcoming()->whereNotNull('booking_id')->count(),
                'completed' => (clone $completed)->count(),
                'earnings' => (int) (clone $completed)->sum('total_price'),
                'earnings_month' => (int) (clone $completed)->where('completed_at', '>=', now()->startOfMonth())->sum('total_price'),
                'rating' => $profile->reviews_avg_rating ? number_format($profile->reviews_avg_rating, 1) : null,
                'reviews' => $profile->reviews_count,
            ];

            $latestReviews = $profile->reviews()
                ->with(['student:id,name,avatar', 'booking:id,subject_id', 'booking.subject:id,name'])
                ->latest()
                ->take(3)
                ->get();

            $upcoming = $profile->schedules()
                ->upcoming()
                ->whereNotNull('booking_id')
                ->with(['booking:id,student_id,subject_id,status', 'booking.student:id,name,avatar', 'booking.subject:id,name'])
                ->chronological()
                ->take(5)
                ->get();
        }

        return view('tutor.dashboard', [
            'profile' => $profile,
            'steps' => $steps,
            'isActive' => $isActive,
            'stats' => $stats,
            'upcoming' => $upcoming,
            'latestReviews' => $latestReviews,
            'isRejected' => $profile?->status === TutorStatus::Rejected,
            'actionCount' => \App\Support\SidebarBadges::tutorActionCount($request->user()),
            // Semua mata kuliah tutor dinonaktifkan admin: profil tidak tampil di pencarian.
            'noActiveSubjects' => $profile?->isApproved() && ! $profile->hasActiveSubjects(),
        ]);
    }
}
