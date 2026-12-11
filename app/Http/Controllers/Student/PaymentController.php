<?php

namespace App\Http\Controllers\Student;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Murid mengunggah bukti bayar -> booking menunggu verifikasi admin.
     */
    public function store(StorePaymentRequest $request, Booking $booking): RedirectResponse
    {
        // File disimpan di disk privat dengan nama acak (bukan nama asli dari murid).
        $path = $request->file('proof')->store('payment-proofs', Payment::PROOF_DISK);

        $saved = DB::transaction(function () use ($request, $booking, $path) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();

            if (! $locked->isStatus(BookingStatus::PendingPayment) || $locked->payment_due_at?->isPast()) {
                return false;
            }

            $locked->payments()->create([
                'amount' => (int) $request->input('amount'),
                'method' => $request->input('method'),
                'sender_name' => $request->input('sender_name'),
                'proof_path' => $path,
                'status' => PaymentStatus::Pending,
            ]);

            $locked->update(['status' => BookingStatus::WaitingVerification]);

            return true;
        });

        if (! $saved) {
            Storage::disk(Payment::PROOF_DISK)->delete($path);

            return redirect()->route('student.bookings.show', $booking)
                ->with('error', __('payments.validation.not_payable'));
        }

        return redirect()->route('student.bookings.show', $booking)
            ->with('success', __('payments.flash.uploaded'));
    }
}
