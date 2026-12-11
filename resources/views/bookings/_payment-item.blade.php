{{-- Ringkasan satu pembayaran. Variabel: $payment, $showProof (bool), $link (URL detail, opsional) --}}
<div class="payment-item">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
        <div class="fw-semibold">
            <i class="bi bi-{{ $payment->method->icon() }} me-1 text-primary" aria-hidden="true"></i>{{ $payment->method->label() }}
            · {{ rupiah($payment->amount) }}
        </div>
        <span class="badge {{ $payment->status->badgeClass() }} flex-shrink-0">{{ $payment->status->label() }}</span>
    </div>
    <div class="small text-muted">
        {{ $payment->sender_name }} · {{ __('payments.submitted.sent_at', ['date' => $payment->created_at->translatedFormat('d M Y, H:i')]) }}
    </div>
    @if ($payment->admin_note)
        <div class="small mt-1"><span class="fw-semibold">{{ __('payments.show.admin_note') }}:</span> {{ $payment->admin_note }}</div>
    @endif
    @if ($showProof || ! empty($link))
        <div class="d-flex flex-wrap gap-3 mt-2 small">
            @if ($showProof)
                <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener" class="link-primary fw-semibold">
                    <i class="bi bi-image me-1" aria-hidden="true"></i>{{ __('payments.submitted.view_proof') }}
                </a>
            @endif
            @if (! empty($link))
                <a href="{{ $link }}" class="link-primary fw-semibold">{{ __('bookings.admin.view_payment') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            @endif
        </div>
    @endif
</div>
