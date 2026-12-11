<?php

namespace App\Http\Controllers\Student;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user();
        $active = BookingStatus::active();

        $pendingPayment = $student->bookings()
            ->where('status', BookingStatus::PendingPayment)
            ->orderBy('payment_due_at')
            ->get(['id', 'code', 'payment_due_at']);

        // Sesi berikutnya dari semua booking yang masih berjalan.
        $upcomingQuery = Schedule::query()
            ->whereHas('booking', fn ($q) => $q->where('student_id', $student->id)->whereIn('status', $active))
            ->upcoming();

        $upcoming = (clone $upcomingQuery)
            ->with(['booking:id,code,status,subject_id,tutor_profile_id,mode', 'booking.subject:id,name,icon', 'booking.tutorProfile.user:id,name'])
            ->chronological()
            ->take(5)
            ->get();

        $stats = [
            'active' => $student->bookings()->whereIn('status', $active)->count(),
            'upcoming' => $upcomingQuery->count(),
            'completed' => $student->bookings()->where('status', BookingStatus::Completed)->count(),
        ];

        $awaitingReview = $student->bookings()->awaitingReview()->count();

        $subjects = Subject::active()
            ->withCount(['tutorProfiles' => fn ($q) => $q->approved()])
            ->orderByDesc('tutor_profiles_count')
            ->orderBy('name')
            ->take(8)
            ->get(['id', 'name', 'slug', 'icon']);

        return view('student.dashboard', compact('pendingPayment', 'awaitingReview', 'upcoming', 'stats', 'subjects'));
    }
}
