<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menampilkan file bukti bayar dari disk privat. File ini tidak bisa diakses lewat URL
 * publik; hanya admin dan murid pemilik booking yang boleh melihatnya.
 */
class PaymentProofController extends Controller
{
    public function __invoke(Payment $payment): StreamedResponse
    {
        Gate::authorize('viewProof', $payment);

        $disk = Storage::disk(Payment::PROOF_DISK);
        abort_unless($disk->exists($payment->proof_path), 404);

        return $disk->response($payment->proof_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            // Jangan disimpan di cache browser: setelah logout (mis. di komputer lab),
            // bukti bayar tidak boleh bisa dibuka lagi oleh orang lain.
            'Cache-Control' => 'private, no-store, max-age=0',
            // File unggahan tidak boleh menjalankan skrip apa pun.
            'Content-Security-Policy' => "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'",
        ]);
    }
}
