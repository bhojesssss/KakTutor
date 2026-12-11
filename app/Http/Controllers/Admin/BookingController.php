<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CancelBookingRequest;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admin memantau semua transaksi booking dan bisa membatalkan booking yang masih berjalan.
 */
class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = BookingStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('q'));

        $bookings = Booking::query()
            ->with(['student:id,name,avatar', 'tutorProfile.user:id,name', 'subject:id,name'])
            ->when($status, fn (Builder $q) => $q->where('status', $status))
            ->when($search !== '', function (Builder $query) use ($search) {
                $term = "%{$search}%";
                $query->where(fn (Builder $q) => $q->where('code', 'like', $term)
                    ->orWhereHas('student', fn (Builder $s) => $s->where('name', 'like', $term))
                    ->orWhereHas('tutorProfile.user', fn (Builder $t) => $t->where('name', 'like', $term)));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['student', 'tutorProfile.user', 'subject', 'schedules', 'payments.verifier:id,name', 'canceller:id,name,role', 'review']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function cancel(CancelBookingRequest $request, Booking $booking): RedirectResponse
    {
        $cancelled = DB::transaction(function () use ($request, $booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked->isStatus(...BookingStatus::active())) {
                return false;
            }

            $locked->cancel($request->user(), $request->input('cancel_reason'));

            return true;
        });

        return redirect()->route('admin.bookings.show', $booking)->with(
            $cancelled ? 'success' : 'error',
            $cancelled ? __('bookings.flash.cancelled', ['code' => $booking->code]) : __('bookings.flash.not_cancellable'),
        );
    }
}
