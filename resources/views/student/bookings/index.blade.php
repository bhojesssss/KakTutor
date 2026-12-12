@extends('layouts.dashboard')

@section('title', __('bookings.title'))
@section('page-title', __('bookings.title'))
@section('page-subtitle', __('bookings.subtitle'))

@section('page-actions')
    <a href="{{ route('tutors.index') }}" class="btn btn-primary">
        <i class="bi bi-search me-1" aria-hidden="true"></i> {{ __('bookings.find_tutor') }}
    </a>
@endsection

@section('dashboard')
    <div class="card-kt">
        <div class="filter-bar border-bottom">
            <nav aria-label="{{ __('bookings.title') }}">
                <ul class="nav nav-pills-kt">
                    @foreach ($tabCounts as $value => $count)
                        <li class="nav-item">
                            <a class="nav-link @if ($tab === $value) active @endif"
                               href="{{ route('student.bookings.index', $value === 'active' ? [] : ['tab' => $value]) }}"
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
                <span class="empty-icon tone-blue"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
                <h2 class="h6 mb-1">{{ __('bookings.empty.'.$tab.'.title') }}</h2>
                <p class="text-muted small mb-3 mx-auto" style="max-width: 24rem;">{{ __('bookings.empty.'.$tab.'.text') }}</p>
                @if (in_array($tab, ['active', 'all'], true))
                    <a href="{{ route('tutors.index') }}" class="btn btn-primary btn-sm">{{ __('bookings.find_tutor') }}</a>
                @endif
            </div>
        @else
            <ul class="list-unstyled mb-0">
                @foreach ($bookings as $booking)
                    @php
                        $next = $booking->schedules->first(fn ($slot) => ! $slot->isPast());
                        $first = $booking->schedules->first();
                    @endphp
                    <li class="booking-row">
                        <span class="subject-icon {{ tone($booking->subject_id) }} flex-shrink-0 d-none d-sm-grid" aria-hidden="true">
                            <i class="bi bi-{{ $booking->subject->icon }}"></i>
                        </span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <a href="{{ route('student.bookings.show', $booking) }}" class="fw-bold text-reset text-decoration-none stretched-link">
                                    {{ $booking->subject->name }}
                                </a>
                                <span class="badge {{ $booking->status->badgeClass() }}">
                                    <i class="bi bi-{{ $booking->status->icon() }} me-1" aria-hidden="true"></i>{{ $booking->status->label() }}
                                </span>
                            </div>
                            <div class="small text-muted">
                                {{ __('bookings.with_tutor', ['name' => $booking->tutorProfile->user->name]) }}
                                · {{ trans_choice('bookings.sessions', $booking->session_count, ['count' => $booking->session_count]) }}
                                · <span class="text-nowrap">{{ $booking->code }}</span>
                            </div>
                            <div class="small mt-1">
                                @if ($booking->isStatus(\App\Enums\BookingStatus::PendingPayment) && $booking->payment_due_at)
                                    <span class="text-due fw-semibold">
                                        <i class="bi bi-alarm me-1" aria-hidden="true"></i>{{ __('bookings.pay_before', ['date' => $booking->payment_due_at->translatedFormat('D, d M H:i')]) }}
                                    </span>
                                @elseif ($next && $booking->isStatus(...\App\Enums\BookingStatus::active()))
                                    <span class="text-primary">
                                        <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>{{ __('bookings.next_session', ['date' => $next->date->translatedFormat('D, d M').' '.$next->timeRange()]) }}
                                    </span>
                                @elseif ($booking->cancelled_at)
                                    <span class="text-muted">
                                        <i class="bi bi-x-circle me-1" aria-hidden="true"></i>{{ __('bookings.cancelled_on', ['date' => $booking->cancelled_at->translatedFormat('d M Y')]) }}
                                    </span>
                                @elseif ($first)
                                    <span class="text-muted">
                                        <i class="bi bi-calendar me-1" aria-hidden="true"></i>{{ $first->date->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                            </div>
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
