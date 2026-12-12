@extends('layouts.dashboard')

@php
    use App\Enums\BookingStatus;
@endphp

@section('title', __('bookings.tutor.title'))
@section('page-title', __('bookings.tutor.title'))
@section('page-subtitle', __('bookings.tutor.subtitle'))

@section('page-actions')
    <div class="text-lg-end">
        <div class="small text-muted">{{ __('bookings.tutor.earnings') }}</div>
        <div class="fw-bold fs-5">{{ rupiah($earnings) }}</div>
    </div>
@endsection

@section('dashboard')
    <div class="card-kt">
        <div class="filter-bar border-bottom">
            <nav aria-label="{{ __('bookings.tutor.title') }}">
                <ul class="nav nav-pills-kt">
                    @foreach ($tabCounts as $value => $count)
                        <li class="nav-item">
                            <a class="nav-link @if ($tab === $value) active @endif"
                               href="{{ route('tutor.bookings.index', $value === 'active' ? [] : ['tab' => $value]) }}"
                               @if ($tab === $value) aria-current="page" @endif>
                                {{ __('bookings.tabs.'.$value) }}<span class="count">{{ $count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        @if ($bookings->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-blue"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                <h2 class="h6 mb-1">{{ __('bookings.tutor.empty.'.$tab.'.title') }}</h2>
                <p class="text-muted small mb-3 mx-auto" style="max-width: 24rem;">{{ __('bookings.tutor.empty.'.$tab.'.text') }}</p>
                @if (in_array($tab, ['active', 'all'], true))
                    <a href="{{ route('tutor.schedules.index') }}" class="btn btn-light btn-sm">{{ __('bookings.tutor.open_schedule') }}</a>
                @endif
            </div>
        @else
            <ul class="list-unstyled mb-0">
                @foreach ($bookings as $booking)
                    @php
                        $next = $booking->schedules->first(fn ($slot) => ! $slot->isPast());
                        $isConfirmed = $booking->isStatus(BookingStatus::Confirmed);
                        $needsInfo = $isConfirmed && ($booking->mode->value === 'online' ? ! $booking->meeting_link : ! $booking->meeting_location);
                        $ready = $booking->canBeCompleted();
                    @endphp
                    <li class="booking-row">
                        <x-avatar :user="$booking->student" :size="40" class="d-none d-sm-inline-flex" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <a href="{{ route('tutor.bookings.show', $booking) }}" class="fw-bold text-reset text-decoration-none stretched-link">
                                    {{ $booking->subject->name }}
                                </a>
                                <span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span>
                                @if ($ready)
                                    <span class="badge badge-soft-accent"><i class="bi bi-flag me-1" aria-hidden="true"></i>{{ __('bookings.tutor.ready_complete') }}</span>
                                @elseif ($needsInfo)
                                    <span class="badge badge-soft-accent">
                                        <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ $booking->mode->value === 'online' ? __('bookings.tutor.needs_link') : __('bookings.tutor.needs_location') }}
                                    </span>
                                @endif
                            </div>
                            <div class="small text-muted">
                                {{ __('bookings.with_student', ['name' => $booking->student->name]) }}
                                · {{ trans_choice('bookings.sessions', $booking->session_count, ['count' => $booking->session_count]) }}
                                · {{ $booking->mode->label() }}
                            </div>
                            @if ($next && $booking->isStatus(...BookingStatus::active()))
                                <div class="small mt-1 text-primary">
                                    <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>{{ __('bookings.next_session', ['date' => $next->date->translatedFormat('D, d M').' '.$next->timeRange()]) }}
                                </div>
                            @elseif ($booking->cancelled_at)
                                <div class="small mt-1 text-muted">{{ __('bookings.cancelled_on', ['date' => $booking->cancelled_at->translatedFormat('d M Y')]) }}</div>
                            @endif
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-bold">{{ rupiah($booking->total_price) }}</div>
                            <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($bookings->hasPages())
                <div class="p-3 border-top">{{ $bookings->links() }}</div>
            @endif
        @endif
    </div>
@endsection
