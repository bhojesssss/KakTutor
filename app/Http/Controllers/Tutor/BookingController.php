<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\MeetingInfoRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Booking yang masuk ke tutor: isi link meeting / lokasi, lalu tandai selesai.
 * Sengaja tidak di belakang middleware tutor.approved: kalau verifikasi tutor dicabut,
 * booking yang sudah dibayar tetap harus bisa diselesaikan.
 */
class BookingController extends Controller
{
    private const TABS = [
        'active' => [BookingStatus::PendingPayment, BookingStatus::WaitingVerification, BookingStatus::Confirmed],
        'completed' => [BookingStatus::Completed],
        'cancelled' => [BookingStatus::Cancelled],
        'all' => [],
    ];

    public function index(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        if (! $profile) {
            return redirect()->route('tutor.profile.edit')->with('warning', __('tutor_profile.flash.need_profile'));
        }

        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'active';

        $bookings = $profile->bookings()
            ->with(['student:id,name,avatar', 'subject:id,name,icon', 'schedules'])
            ->when(self::TABS[$tab], fn ($q, $statuses) => $q->whereIn('status', $statuses))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $profile->bookings()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $tabCounts = collect(self::TABS)->map(fn ($statuses) => $statuses
            ? collect($statuses)->sum(fn (BookingStatus $s) => $counts[$s->value] ?? 0)
            : $counts->sum());

        $earnings = $profile->bookings()->where('status', BookingStatus::Completed)->sum('total_price');

        return view('tutor.bookings.index', compact('bookings', 'tab', 'tabCounts', 'earnings'));
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('manage', $booking);

        $booking->load(['student', 'subject', 'schedules', 'tutorProfile', 'canceller:id,name,role', 'review']);

        return view('tutor.bookings.show', compact('booking'));
    }

    public function updateMeeting(MeetingInfoRequest $request, Booking $booking): RedirectResponse
    {
        if (! $booking->isStatus(BookingStatus::Confirmed)) {
            return back()->with('error', __('bookings.flash.meeting_locked'));
        }

        $booking->update($booking->mode->value === 'online'
            ? ['meeting_link' => $request->input('meeting_link')]
            : ['meeting_location' => $request->input('meeting_location')]);

        return redirect()->route('tutor.bookings.show', $booking)->with('success', __('bookings.flash.meeting_saved'));
    }

    public function complete(Booking $booking): RedirectResponse
    {
        Gate::authorize('manage', $booking);

        $done = DB::transaction(function () use ($booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();
            $locked->load('schedules');

            if (! $locked->canBeCompleted()) {
                return false;
            }

            $locked->update(['status' => BookingStatus::Completed, 'completed_at' => now()]);

            return true;
        });

        return redirect()->route('tutor.bookings.show', $booking)->with(
            $done ? 'success' : 'error',
            $done ? __('bookings.flash.completed', ['code' => $booking->code]) : __('bookings.flash.not_completable'),
        );
    }
}
