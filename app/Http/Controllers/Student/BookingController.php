<?php

namespace App\Http\Controllers\Student;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CancelBookingRequest;
use App\Http\Requests\Student\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** Tab di halaman "Booking Saya" beserta status yang termasuk di dalamnya. */
    private const TABS = [
        'active' => [BookingStatus::PendingPayment, BookingStatus::WaitingVerification, BookingStatus::Confirmed],
        'completed' => [BookingStatus::Completed],
        'cancelled' => [BookingStatus::Cancelled],
        'all' => [],
    ];

    public function index(Request $request): View
    {
        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'active';
        $student = $request->user();

        $bookings = $student->bookings()
            ->with(['tutorProfile.user:id,name,avatar', 'subject:id,name,icon', 'schedules'])
            ->when(self::TABS[$tab], fn ($q, $statuses) => $q->whereIn('status', $statuses))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $student->bookings()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tabCounts = collect(self::TABS)->map(fn ($statuses) => $statuses
            ? collect($statuses)->sum(fn (BookingStatus $s) => $counts[$s->value] ?? 0)
            : $counts->sum());

        return view('student.bookings.index', compact('bookings', 'tab', 'tabCounts'));
    }

    /**
     * Booking beberapa slot sekaligus.
     *
     * Semua langkah dibungkus satu transaksi database. Slot yang dipilih dikunci dengan
     * SELECT ... FOR UPDATE, jadi kalau dua murid menekan "Booking" bersamaan untuk slot
     * yang sama, request kedua menunggu sampai yang pertama selesai, lalu melihat bahwa
     * slot sudah terisi dan ditolak. Kalau satu langkah gagal, semuanya dibatalkan (rollback).
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $tutor = $request->tutor();
        $ids = $request->scheduleIds();

        $booking = DB::transaction(function () use ($request, $tutor, $ids) {
            $slots = Schedule::query()
                ->whereKey($ids)
                ->where('tutor_profile_id', $tutor->id)
                ->chronological()
                ->lockForUpdate()
                ->get();

            $taken = $slots->filter(fn (Schedule $slot) => $slot->isBooked());
            if ($slots->count() !== count($ids) || $taken->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'schedules' => trans_choice('bookings.validation.slots_taken', max($taken->count(), 1), [
                        'slots' => $taken->map(fn ($slot) => StoreBookingRequest::slotLabel($slot))->join(', ') ?: '—',
                    ]),
                ]);
            }

            $count = $slots->count();
            $price = $tutor->price_per_session;

            $due = Booking::paymentDeadline($slots->first()->startsAt());

            $booking = Booking::create([
                'student_id' => $request->user()->id,
                'tutor_profile_id' => $tutor->id,
                'subject_id' => $request->integer('subject_id'),
                'mode' => $request->input('mode'),
                'session_count' => $count,
                'price_per_session' => $price,
                'total_price' => $price * $count,
                'status' => BookingStatus::PendingPayment,
                'notes' => $request->filled('notes') ? trim($request->input('notes')) : null,
                'meeting_location' => $request->input('mode') === 'offline' ? $tutor->location : null,
                'payment_due_at' => $due,
            ]);

            Schedule::whereKey($slots->modelKeys())->update(['booking_id' => $booking->id]);

            return $booking;
        });

        return redirect()
            ->route('student.bookings.show', $booking)
            ->with('success', __('bookings.flash.created', ['code' => $booking->code]));
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['tutorProfile.user', 'subject', 'schedules', 'latestPayment', 'canceller', 'review']);

        return view('student.bookings.show', [
            'booking' => $booking,
            'accounts' => config('kaktutor.payment_accounts'),
        ]);
    }

    /**
     * Murid hanya bisa membatalkan sebelum mengunggah bukti bayar (belum ada uang masuk).
     */
    public function cancel(CancelBookingRequest $request, Booking $booking): RedirectResponse
    {
        $cancelled = DB::transaction(function () use ($request, $booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked->isStatus(BookingStatus::PendingPayment)) {
                return false;
            }

            $locked->cancel($request->user(), $request->input('cancel_reason'));

            return true;
        });

        return redirect()->route('student.bookings.show', $booking)->with(
            $cancelled ? 'success' : 'error',
            $cancelled ? __('bookings.flash.cancelled', ['code' => $booking->code]) : __('bookings.flash.not_cancellable'),
        );
    }
}
