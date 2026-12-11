{{-- Siapa yang membatalkan & alasannya. Variabel: $booking (relasi canceller) --}}
@php
    $by = $booking->isExpired() ? 'system' : ($booking->canceller?->isAdmin() ? 'admin' : 'student');
@endphp
<div class="callout-note mt-2 small">
    <div class="fw-semibold">{{ __('bookings.cancelled_by.'.$by) }} · {{ $booking->cancelled_at?->translatedFormat('d M Y, H:i') }}</div>
    @if ($booking->cancel_reason)
        <div>“{{ $booking->cancel_reason }}”</div>
    @endif
</div>
