@extends('layouts.dashboard')

@section('title', __('dashboard.tutor.title'))
@section('page-title', __('dashboard.greeting', ['name' => auth()->user()->name]))
@section('page-subtitle', $isActive ? __('dashboard.tutor.subtitle_active') : __('dashboard.tutor.subtitle'))

@section('dashboard')
    @if ($noActiveSubjects)
        <div class="callout callout-warning mb-4 flex-wrap" role="status">
            <i class="bi bi-eye-slash callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ __('dashboard.tutor.hidden_title') }}</div>
                <p class="mb-0">{{ __('dashboard.tutor.hidden_text') }}</p>
            </div>
            <a href="{{ route('tutor.profile.edit') }}" class="btn btn-primary btn-sm align-self-center">
                {{ __('dashboard.tutor.hidden_action') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    @if ($actionCount > 0)
        <div class="callout callout-warning mb-4 flex-wrap" role="status">
            <i class="bi bi-inbox callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ trans_choice('dashboard.tutor.action_needed', $actionCount, ['count' => $actionCount]) }}</div>
                <p class="mb-0">{{ __('dashboard.tutor.action_needed_text') }}</p>
            </div>
            <a href="{{ route('tutor.bookings.index') }}" class="btn btn-primary btn-sm align-self-center">
                {{ __('dashboard.tutor.open_bookings') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    @if ($stats)
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <x-stat-card icon="person-video3" tone="blue" :value="$stats['upcoming_sessions']" :label="__('dashboard.tutor.stats.upcoming_sessions')" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card icon="check2-circle" tone="purple" :value="$stats['completed']" :label="__('dashboard.tutor.stats.completed')" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card icon="cash-stack" tone="green" :value="rupiah_compact($stats['earnings'])" :label="__('dashboard.tutor.stats.earnings')"
                             :sub="__('dashboard.tutor.stats.earnings_sub', ['amount' => rupiah_compact($stats['earnings_month'])])" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card icon="star" tone="yellow" :value="$stats['rating'] ?? __('dashboard.tutor.no_rating')" :label="__('dashboard.tutor.stats.rating')"
                             :sub="trans_choice('dashboard.admin.kpi.rating_sub', $stats['reviews'], ['count' => $stats['reviews']])" />
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            @unless ($isActive)
                {{-- Onboarding --}}
                @php
                    $doneCount = collect($steps)->where('done', true)->count();
                @endphp
                <section class="card-kt p-4 @if ($stats) mb-4 @endif" aria-labelledby="onboarding-heading">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h2 class="h5 mb-0" id="onboarding-heading">{{ __('dashboard.tutor.onboarding_title') }}</h2>
                        <span class="small text-muted">{{ __('dashboard.tutor.progress', ['done' => $doneCount, 'total' => count($steps)]) }}</span>
                    </div>
                    <ol class="list-unstyled mb-0">
                        @foreach ($steps as $i => $step)
                            @php
                                $text = __('dashboard.tutor.steps.'.$step['key'].'.text');
                                if ($step['key'] === 'approval' && ! $step['done'] && $step['status']) {
                                    $text = $isRejected ? __('dashboard.tutor.steps.approval_rejected') : __('dashboard.tutor.steps.approval_pending');
                                }
                                // Tombol aksi hanya untuk langkah berikutnya yang bisa dikerjakan.
                                $action = null;
                                if (! $step['done'] && ! ($step['locked'] ?? false) && isset($step['route'])) {
                                    $action = [$step['route'], __('dashboard.tutor.steps.'.$step['key'].'.action')];
                                } elseif ($step['key'] === 'approval' && $isRejected) {
                                    $action = ['tutor.profile.edit', __('dashboard.tutor.steps.approval_action')];
                                }
                            @endphp
                            <li class="onboarding-step @if ($step['done']) is-done @endif">
                                <span class="step-dot" aria-hidden="true">
                                    @if ($step['done'])
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </span>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-semibold">{{ __('dashboard.tutor.steps.'.$step['key'].'.title') }}</span>
                                        <span class="badge {{ $step['done'] ? 'badge-soft' : ($step['key'] === 'approval' && $isRejected ? 'badge-soft-danger' : 'badge-soft-muted') }}">
                                            @if ($step['key'] === 'approval' && ! $step['done'] && $step['status'])
                                                {{ $step['status']->label() }}
                                            @else
                                                {{ $step['done'] ? __('dashboard.tutor.done') : __('dashboard.tutor.todo') }}
                                            @endif
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-0 mt-1">{{ $text }}</p>
                                    @if ($action)
                                        <a href="{{ route($action[0]) }}" class="btn btn-primary btn-sm mt-2">
                                            {{ $action[1] }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endunless

            @if ($stats)
                {{-- Sesi terdekat --}}
                <section class="card-kt" aria-labelledby="upcoming-heading">
                    <div class="d-flex justify-content-between align-items-center gap-2 p-4 pb-3">
                        <h2 class="h5 mb-0" id="upcoming-heading">{{ __('dashboard.tutor.upcoming_title') }}</h2>
                        <a href="{{ route('tutor.schedules.index') }}" class="small link-primary">{{ __('dashboard.tutor.see_schedule') }}</a>
                    </div>
                    @forelse ($upcoming as $slot)
                        <div class="slot-row position-relative">
                            <div class="date-badge {{ tone($slot->date->day) }} flex-shrink-0">
                                <span class="date-badge-month">{{ $slot->date->translatedFormat('D') }}</span>
                                <span class="date-badge-day">{{ $slot->date->format('d') }}</span>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <a href="{{ route('tutor.bookings.show', $slot->booking) }}" class="fw-semibold text-reset text-decoration-none stretched-link">{{ $slot->timeRange() }} · {{ $slot->booking->subject->name }}</a>
                                <div class="small text-muted text-truncate">{{ $slot->booking->student->name }} · {{ $slot->booking->status->label() }}</div>
                            </div>
                            <x-avatar :user="$slot->booking->student" :size="36" />
                        </div>
                    @empty
                        <div class="empty-state pt-2">
                            <span class="empty-icon tone-red"><i class="bi bi-calendar-heart" aria-hidden="true"></i></span>
                            <p class="text-muted small mb-0">{{ __('dashboard.tutor.upcoming_empty') }}</p>
                        </div>
                    @endforelse
                </section>
            @endif
        </div>

        <div class="col-xl-4">
            @if ($profile)
                <section class="card-kt p-4" aria-labelledby="quick-heading">
                    <h2 class="h6 section-label" id="quick-heading">{{ __('dashboard.tutor.quick_actions') }}</h2>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge {{ $profile->status->badgeClass() }}">{{ $profile->status->label() }}</span>
                        <span class="small text-muted">{{ rupiah($profile->price_per_session) }} / {{ __('app.labels.session') }}</span>
                    </div>
                    @if ($stats)
                        <p class="small mb-3">
                            <i class="bi bi-calendar-check text-primary me-1" aria-hidden="true"></i>{{ trans_choice('dashboard.tutor.open_slots_line', $stats['open_slots'], ['count' => $stats['open_slots']]) }}
                        </p>
                    @endif
                    <div class="d-grid gap-2">
                        @if ($profile->isApproved())
                            <a href="{{ route('tutor.schedules.create') }}" class="btn btn-primary">
                                <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i> {{ __('dashboard.tutor.add_slot') }}
                            </a>
                        @endif
                        <a href="{{ route('tutor.profile.edit') }}" class="btn btn-light">
                            <i class="bi bi-person-badge me-1" aria-hidden="true"></i> {{ __('dashboard.tutor.edit_profile') }}
                        </a>
                    </div>
                </section>
            @endif

            @if ($stats)
                <section class="card-kt p-4 mt-4" aria-labelledby="latest-reviews-heading">
                    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                        <h2 class="h6 section-label mb-0" id="latest-reviews-heading">{{ __('reviews.tutor.latest') }}</h2>
                        @if ($latestReviews->isNotEmpty())
                            <a href="{{ route('tutor.reviews.index') }}" class="small link-primary">{{ __('reviews.tutor.see_all') }}</a>
                        @endif
                    </div>
                    @forelse ($latestReviews as $review)
                        <article class="review-item">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <x-avatar :user="$review->student" :size="28" />
                                <span class="fw-semibold small flex-grow-1 text-truncate">{{ $review->student->name }}</span>
                                <x-stars :rating="$review->rating" class="rating-star small" />
                            </div>
                            <div class="small text-muted mb-1">{{ $review->booking->subject->name }} · {{ $review->created_at->diffForHumans() }}</div>
                            @if ($review->comment)
                                <p class="small mb-0 text-clamp-2">{{ $review->comment }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="small text-muted mb-0">{{ __('reviews.tutor.empty_text') }}</p>
                    @endforelse
                </section>
            @endif
        </div>
    </div>
@endsection
