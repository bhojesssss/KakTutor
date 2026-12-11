<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\TutorStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use App\Support\ChartScale;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CHART_WEEKS = 8;

    public function __invoke(): View
    {
        // Pembayaran yang diterima admin, untuk booking yang tidak dibatalkan.
        $paid = fn (): Builder => Payment::query()
            ->where('status', PaymentStatus::Verified)
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [BookingStatus::Confirmed, BookingStatus::Completed]));

        $stats = [
            'revenue' => (int) $paid()->sum('amount'),
            'revenue_month' => (int) $paid()->where('verified_at', '>=', now()->startOfMonth())->sum('amount'),
            'bookings_month' => Booking::where('created_at', '>=', now()->startOfMonth())->count(),
            'active' => Booking::whereIn('status', BookingStatus::active())->count(),
            'completed' => Booking::where('status', BookingStatus::Completed)->count(),
            'rating' => Review::avg('rating'),
            'reviews' => Review::count(),
        ];

        $users = [
            'users' => User::count(),
            'students' => User::where('role', UserRole::Student)->count(),
            'tutors' => User::where('role', UserRole::Tutor)->count(),
            'new' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // Grafik: nilai pembayaran diterima per minggu (Senin-Minggu), 8 minggu terakhir.
        $start = now()->startOfWeek()->subWeeks(self::CHART_WEEKS - 1);
        $payments = $paid()->where('verified_at', '>=', $start)->get(['amount', 'verified_at']);
        $weekly = collect(range(0, self::CHART_WEEKS - 1))->map(function (int $i) use ($start, $payments) {
            $from = $start->copy()->addWeeks($i);
            $to = $from->copy()->endOfWeek();
            $items = $payments->filter(fn (Payment $p) => $p->verified_at->between($from, $to));

            return [
                'from' => $from,
                'to' => $to,
                'amount' => (int) $items->sum('amount'),
                'count' => $items->count(),
                'current' => $i === self::CHART_WEEKS - 1,
            ];
        });
        $ticks = ChartScale::ticks($weekly->max('amount'));

        $topSubjects = Subject::query()
            ->withCount(['bookings' => fn ($q) => $q->where('status', '!=', BookingStatus::Cancelled)])
            ->having('bookings_count', '>', 0)
            ->orderByDesc('bookings_count')
            ->orderBy('name')
            ->take(5)
            ->get(['id', 'name', 'icon']);

        $topTutors = TutorProfile::approved()
            ->with('user:id,name,avatar')
            ->withRating()
            ->has('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count')
            ->take(5)
            ->get();

        $recentUsers = User::latest()->take(6)->get();
        $pendingTutors = TutorProfile::where('status', TutorStatus::Pending)->count();
        $pendingPayments = Payment::where('status', PaymentStatus::Pending)->count();

        return view('admin.dashboard', compact(
            'stats', 'users', 'weekly', 'ticks', 'topSubjects', 'topTutors',
            'recentUsers', 'pendingTutors', 'pendingPayments',
        ));
    }
}
