<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Verifikasi bukti bayar. Diterima -> booking terkonfirmasi.
 * Ditolak -> booking kembali menunggu pembayaran dan murid mengunggah ulang.
 */
class PaymentController extends Controller
{
    private const TABS = ['pending', 'verified', 'rejected', 'all'];

    public function index(Request $request): View
    {
        $tab = in_array($request->query('status'), self::TABS, true) ? $request->query('status') : 'pending';
        $search = trim((string) $request->query('q'));

        $payments = Payment::query()
            ->with(['booking:id,code,student_id,total_price,status', 'booking.student:id,name,avatar'])
            ->when($tab !== 'all', fn (Builder $q) => $q->where('status', $tab))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->whereHas('booking', fn (Builder $b) => $b->where('code', 'like', "%{$search}%")
                    ->orWhereHas('student', fn (Builder $s) => $s->where('name', 'like', "%{$search}%")));
            })
            // Antrean dicek dari yang paling lama menunggu.
            ->when($tab === 'pending', fn (Builder $q) => $q->oldest(), fn (Builder $q) => $q->latest())
            ->paginate(15)
            ->withQueryString();

        $counts = Payment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $tabCounts = collect(self::TABS)->mapWithKeys(fn ($t) => [$t => $t === 'all' ? $counts->sum() : ($counts[$t] ?? 0)]);

        return view('admin.payments.index', compact('payments', 'tab', 'search', 'tabCounts'));
    }

    public function show(Payment $payment): View
    {
        $payment->load([
            'verifier:id,name',
            'booking.student',
            'booking.tutorProfile.user',
            'booking.subject',
            'booking.schedules',
            'booking.payments.verifier:id,name',
        ]);

        return view('admin.payments.show', ['payment' => $payment, 'booking' => $payment->booking]);
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        $result = DB::transaction(function () use ($request, $payment) {
            $booking = Booking::whereKey($payment->booking_id)->lockForUpdate()->first();
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if ($locked->status !== PaymentStatus::Pending) {
                return 'not_pending';
            }
            if (! $booking->isStatus(BookingStatus::WaitingVerification)) {
                return 'not_actionable';
            }

            $locked->update([
                'status' => PaymentStatus::Verified,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            $booking->update(['status' => BookingStatus::Confirmed, 'confirmed_at' => now()]);

            return 'ok';
        });

        return $this->redirectAfter($payment, $result, 'approved');
    }

    public function reject(RejectPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $result = DB::transaction(function () use ($request, $payment) {
            $booking = Booking::whereKey($payment->booking_id)->lockForUpdate()->first();
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if ($locked->status !== PaymentStatus::Pending) {
                return 'not_pending';
            }
            if (! $booking->isStatus(BookingStatus::WaitingVerification)) {
                return 'not_actionable';
            }

            $locked->update([
                'status' => PaymentStatus::Rejected,
                'admin_note' => trim($request->input('admin_note')),
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            // Murid diberi batas waktu baru untuk mengunggah ulang.
            $firstSession = $booking->schedules()->first();
            $booking->update([
                'status' => BookingStatus::PendingPayment,
                'payment_due_at' => Booking::paymentDeadline($firstSession->startsAt()),
            ]);

            return 'ok';
        });

        return $this->redirectAfter($payment, $result, 'rejected');
    }

    private function redirectAfter(Payment $payment, string $result, string $action): RedirectResponse
    {
        $code = $payment->booking->code;

        return match ($result) {
            'ok' => redirect()->route('admin.payments.index')
                ->with('success', __('payments.flash.'.$action, ['code' => $code])),
            'not_pending' => redirect()->route('admin.payments.show', $payment)
                ->with('info', __('payments.flash.not_pending')),
            default => redirect()->route('admin.payments.show', $payment)
                ->with('error', __('payments.show.not_actionable', ['status' => strtolower($payment->booking->fresh()->status->label())])),
        };
    }
}
