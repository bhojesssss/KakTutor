<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\TeachingMode;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman publik: daftar tutor (dengan filter) dan profil tutor + panel booking.
 * Hanya tutor yang sudah diverifikasi admin yang tampil.
 */
class TutorBrowseController extends Controller
{
    public const PRICE_OPTIONS = [70000, 80000, 100000, 150000];

    public const SORTS = ['recommended', 'rating', 'price_asc', 'price_desc', 'newest'];

    /** Slot yang ditampilkan di profil tutor: sampai sekian hari ke depan. */
    public const SLOT_WINDOW_DAYS = 30;

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q')),
            'subject' => (string) $request->query('subject'),
            'mode' => in_array($request->query('mode'), ['online', 'offline'], true) ? $request->query('mode') : '',
            'price' => in_array((int) $request->query('price'), self::PRICE_OPTIONS, true) ? (int) $request->query('price') : null,
            'sort' => in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'recommended',
        ];

        $subject = $filters['subject'] !== '' ? Subject::active()->where('slug', $filters['subject'])->first() : null;

        $tutors = TutorProfile::query()
            ->listed()
            ->with(['user:id,name,avatar', 'subjects' => fn ($q) => $q->active()->orderBy('name')])
            ->withRating()
            ->withCount(['schedules as open_slots_count' => fn ($q) => $q->available()])
            ->withMin(['schedules as next_slot_date' => fn ($q) => $q->available()], 'date')
            ->when($subject, fn (Builder $q) => $q->whereHas('subjects', fn ($s) => $s->whereKey($subject->id)))
            ->when($filters['q'] !== '', function (Builder $query) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $query->where(function (Builder $q) use ($term) {
                    $q->where('headline', 'like', $term)
                        ->orWhere('bio', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term))
                        ->orWhereHas('subjects', fn ($s) => $s->where('name', 'like', $term));
                });
            })
            // Mode "online" juga mencakup tutor yang bisa dua-duanya.
            ->when($filters['mode'] !== '', fn (Builder $q) => $q->whereIn('teaching_mode', [$filters['mode'], TeachingMode::Both->value]))
            ->when($filters['price'], fn (Builder $q, int $price) => $q->where('price_per_session', '<=', $price))
            ->tap(fn (Builder $q) => $this->applySort($q, $filters['sort']))
            ->paginate(9)
            ->withQueryString();

        $subjects = Subject::active()
            ->withCount(['tutorProfiles' => fn ($q) => $q->listed()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        $isFiltered = $filters['q'] !== '' || $subject || $filters['mode'] !== '' || $filters['price'];

        return view('tutors.index', compact('tutors', 'subjects', 'subject', 'filters', 'isFiltered'));
    }

    public function show(Request $request, TutorProfile $tutorProfile): View
    {
        abort_unless($tutorProfile->isApproved(), 404);

        $tutorProfile->load(['user', 'subjects' => fn ($q) => $q->active()->orderBy('name')])
            ->loadAvg('reviews', 'rating')
            ->loadCount([
                'reviews',
                'bookings as completed_bookings_count' => fn ($q) => $q->where('status', BookingStatus::Completed),
            ]);

        // Ulasan: 6 terbaru, atau semua (maks. 50) kalau murid menekan "Lihat semua ulasan".
        $showAllReviews = $request->boolean('all_reviews');
        $reviews = $tutorProfile->reviews()->with('student:id,name,avatar')->latest()->take($showAllReviews ? 50 : 6)->get();

        // Slot yang masih bisa dibooking (minimal beberapa jam sebelum mulai), dikelompokkan per tanggal.
        // Tutor tanpa mata kuliah aktif belum bisa dibooking, jadi slotnya tidak ditampilkan.
        $slotDays = $tutorProfile->subjects->isEmpty() ? collect() : $tutorProfile->schedules()
            ->available()
            ->whereDate('date', '<=', today()->addDays(self::SLOT_WINDOW_DAYS))
            ->chronological()
            ->get()
            ->filter(fn (Schedule $slot) => $slot->startsAt()->gte(now()->addHours(Booking::MIN_LEAD_HOURS)))
            ->groupBy(fn (Schedule $slot) => $slot->date->toDateString());

        // Tamu yang membuka profil tutor diarahkan kembali ke sini setelah login.
        if (! $request->user()) {
            $request->session()->put('url.intended', $request->fullUrl());
        }

        $selectedSubject = $tutorProfile->subjects->firstWhere('slug', $request->query('subject'));

        return view('tutors.show', [
            'tutor' => $tutorProfile,
            'reviews' => $reviews,
            'showAllReviews' => $showAllReviews,
            'distribution' => $tutorProfile->ratingDistribution(),
            'slotDays' => $slotDays,
            'selectedSubject' => $selectedSubject,
        ]);
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            'price_asc' => $query->orderBy('price_per_session'),
            'price_desc' => $query->orderByDesc('price_per_session'),
            'newest' => $query->orderByDesc('approved_at'),
            // Rekomendasi: tutor yang punya slot kosong dulu, lalu rating & jumlah ulasan.
            default => $query->orderByRaw('open_slots_count = 0')
                ->orderByDesc('reviews_avg_rating')
                ->orderByDesc('reviews_count'),
        };

        $query->orderBy('id');
    }
}
