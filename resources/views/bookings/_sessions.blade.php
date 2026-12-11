{{-- Daftar sesi sebuah booking. Variabel: $booking (dengan relasi schedules & tutorProfile) --}}
<section class="card-kt mb-4" aria-labelledby="sec-schedule">
    <div class="p-4 pb-2 d-flex justify-content-between align-items-baseline gap-2">
        <h2 class="h6 section-label mb-0" id="sec-schedule">{{ __('bookings.show.schedule') }}</h2>
        <span class="small text-muted text-end">
            {{ trans_choice('bookings.sessions', $booking->session_count, ['count' => $booking->session_count]) }}
            · {{ duration_label($booking->tutorProfile->session_duration) }}
        </span>
    </div>

    @if ($booking->schedules->isEmpty())
        <p class="px-4 pb-4 pt-2 mb-0 small text-muted">{{ __('bookings.show.slots_released') }}</p>
    @else
        <ol class="list-unstyled mb-0">
            @foreach ($booking->schedules as $i => $slot)
                @php
                    $done = $slot->endsAt()->isPast();
                @endphp
                <li class="slot-row @if ($done) is-past @endif">
                    <span class="session-number" aria-hidden="true">{{ $i + 1 }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $slot->date->translatedFormat('l, d F Y') }}</div>
                        <div class="small text-muted slot-time">{{ $slot->timeRange() }}</div>
                    </div>
                    @if (! $booking->isStatus(\App\Enums\BookingStatus::Cancelled))
                        <span class="badge {{ $done ? 'badge-soft-muted' : 'badge-soft' }}">
                            {{ $done ? __('bookings.show.session_done') : __('bookings.show.session_upcoming') }}
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    @endif
</section>
