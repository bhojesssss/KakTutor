@extends('layouts.dashboard')

@section('title', __('dashboard.student.title'))
@section('page-title', __('dashboard.greeting', ['name' => auth()->user()->name]))
@section('page-subtitle', __('dashboard.student.subtitle'))

@section('page-actions')
    <a href="{{ route('tutors.index') }}" class="btn btn-primary">
        <i class="bi bi-search me-1" aria-hidden="true"></i> {{ __('dashboard.student.find_tutor') }}
    </a>
@endsection

@section('dashboard')
    @php
        $statCards = [
            ['key' => 'active', 'icon' => 'journal-bookmark', 'tone' => 'blue'],
            ['key' => 'upcoming', 'icon' => 'calendar-event', 'tone' => 'yellow'],
            ['key' => 'completed', 'icon' => 'check2-circle', 'tone' => 'green'],
        ];
    @endphp

    @if ($pendingPayment->isNotEmpty())
        <div class="callout callout-warning mb-4">
            <i class="bi bi-wallet2 callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ trans_choice('dashboard.student.pending_payment', $pendingPayment->count(), ['count' => $pendingPayment->count()]) }}</div>
                <div class="small">{{ __('dashboard.student.pending_payment_text') }}</div>
            </div>
            <a href="{{ route('student.bookings.show', $pendingPayment->first()) }}" class="btn btn-accent btn-sm flex-shrink-0 align-self-center">
                {{ __('dashboard.student.pay_now') }}
            </a>
        </div>
    @endif

    @if ($awaitingReview > 0)
        <div class="callout callout-info mb-4">
            <i class="bi bi-star callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ trans_choice('dashboard.student.awaiting_review', $awaitingReview, ['count' => $awaitingReview]) }}</div>
                <div class="small">{{ __('dashboard.student.awaiting_review_text') }}</div>
            </div>
            <a href="{{ route('student.reviews.index') }}" class="btn btn-primary btn-sm flex-shrink-0 align-self-center">
                {{ __('reviews.pending.write') }}
            </a>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach ($statCards as $card)
            <div class="col-4">
                <div class="card-kt stat-card tone-{{ $card['tone'] }} d-flex align-items-center gap-3">
                    <span class="stat-icon flex-shrink-0 d-none d-md-grid">
                        <i class="bi bi-{{ $card['icon'] }}" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="stat-value">{{ $stats[$card['key']] }}</div>
                        <div class="stat-label">{{ __('dashboard.student.stats.'.$card['key']) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <section class="card-kt h-100" aria-labelledby="upcoming-heading">
                <div class="p-4 pb-2 d-flex justify-content-between align-items-baseline gap-2">
                    <h2 class="h5 mb-0" id="upcoming-heading">{{ __('dashboard.student.upcoming') }}</h2>
                    <a href="{{ route('student.bookings.index') }}" class="small fw-semibold link-primary">{{ __('dashboard.student.see_bookings') }}</a>
                </div>

                @if ($upcoming->isEmpty())
                    <div class="empty-state">
                        <span class="empty-icon tone-yellow"><i class="bi bi-calendar2-week" aria-hidden="true"></i></span>
                        <h3 class="h6 mb-1">{{ __('dashboard.student.empty_title') }}</h3>
                        <p class="text-muted small mb-3 mx-auto" style="max-width: 24rem;">{{ __('dashboard.student.empty_text') }}</p>
                        <a href="{{ route('tutors.index') }}" class="btn btn-primary btn-sm">{{ __('dashboard.student.find_tutor') }}</a>
                    </div>
                @else
                    <ul class="list-unstyled mb-0">
                        @foreach ($upcoming as $slot)
                            @php
                                $booking = $slot->booking;
                            @endphp
                            <li class="booking-row">
                                <div class="date-badge {{ tone($slot->date->day) }} flex-shrink-0" aria-hidden="true">
                                    <span class="date-badge-day">{{ $slot->date->format('d') }}</span>
                                    <span class="date-badge-month">{{ $slot->date->translatedFormat('M') }}</span>
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <a href="{{ route('student.bookings.show', $booking) }}" class="fw-bold text-reset text-decoration-none stretched-link">
                                        {{ $booking->subject->name }}
                                    </a>
                                    <div class="small text-muted">
                                        {{ $slot->date->translatedFormat('l') }}, {{ $slot->timeRange() }}
                                        · {{ $booking->tutorProfile->user->name }}
                                    </div>
                                </div>
                                <span class="badge {{ $booking->status->badgeClass() }} flex-shrink-0">{{ $booking->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <div class="col-xl-5">
            <section class="card-kt p-4 h-100" aria-labelledby="subjects-heading">
                <h2 class="h5 mb-1" id="subjects-heading">{{ __('dashboard.student.subjects_title') }}</h2>
                <p class="small text-muted mb-3">{{ __('dashboard.student.subjects_text') }}</p>
                <div class="d-grid gap-2">
                    @foreach ($subjects as $subject)
                        <a href="{{ route('tutors.index', ['subject' => $subject->slug]) }}" class="subject-link">
                            <span class="subject-icon {{ tone($subject->id) }}" aria-hidden="true"><i class="bi bi-{{ $subject->icon }}"></i></span>
                            <span class="flex-grow-1 fw-semibold">{{ $subject->name }}</span>
                            <span class="small text-muted text-nowrap">{{ trans_choice('dashboard.student.tutors_count', $subject->tutor_profiles_count, ['count' => $subject->tutor_profiles_count]) }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
