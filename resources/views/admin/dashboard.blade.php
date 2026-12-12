@extends('layouts.dashboard')

@section('title', __('dashboard.admin.title'))
@section('page-title', __('dashboard.greeting', ['name' => auth()->user()->name]))
@section('page-subtitle', __('dashboard.admin.subtitle'))

@section('dashboard')
    @if ($pendingPayments > 0)
        <div class="callout callout-info mb-4 flex-wrap" role="status">
            <i class="bi bi-receipt callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ trans_choice('dashboard.admin.pending_payments', $pendingPayments, ['count' => $pendingPayments]) }}</div>
                <p class="mb-0">{{ __('dashboard.admin.pending_payments_text') }}</p>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-primary btn-sm align-self-center">
                {{ __('dashboard.admin.check_payments') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    @if ($pendingTutors > 0)
        <div class="callout callout-warning mb-4 flex-wrap" role="status">
            <i class="bi bi-hourglass-split callout-icon" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ trans_choice('dashboard.admin.pending_tutors', $pendingTutors, ['count' => $pendingTutors]) }}</div>
                <p class="mb-0">{{ __('dashboard.admin.pending_tutors_text') }}</p>
            </div>
            <a href="{{ route('admin.tutors.index') }}" class="btn btn-primary btn-sm align-self-center">
                {{ __('dashboard.admin.review_now') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    @php
        $rating = $stats['rating'] ? number_format($stats['rating'], 1) : '—';
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-stat-card icon="cash-stack" tone="green" :value="rupiah_compact($stats['revenue'])" :label="__('dashboard.admin.kpi.revenue')"
                         :sub="__('dashboard.admin.kpi.revenue_sub', ['amount' => rupiah_compact($stats['revenue_month'])])" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="journal-plus" tone="blue" :value="$stats['bookings_month']" :label="__('dashboard.admin.kpi.bookings_month')"
                         :sub="__('dashboard.admin.kpi.active_sub', ['count' => $stats['active']])" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="check2-circle" tone="purple" :value="$stats['completed']" :label="__('dashboard.admin.kpi.completed')" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="star" tone="yellow" :value="$rating" :label="__('dashboard.admin.kpi.rating')"
                         :sub="trans_choice('dashboard.admin.kpi.rating_sub', $stats['reviews'], ['count' => $stats['reviews']])" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <section class="card-kt p-4 h-100" aria-labelledby="chart-heading">
                <h2 class="h5 mb-1" id="chart-heading">{{ __('dashboard.admin.chart.title') }}</h2>
                <p class="small text-muted mb-0">{{ __('dashboard.admin.chart.subtitle') }}</p>
                @include('admin._weekly-chart')
            </section>
        </div>
        <div class="col-xl-4">
            <section class="card-kt p-4 h-100" aria-labelledby="subjects-heading">
                <h2 class="h5 mb-1" id="subjects-heading">{{ __('dashboard.admin.top_subjects.title') }}</h2>
                <p class="small text-muted">{{ __('dashboard.admin.top_subjects.subtitle') }}</p>
                @if ($topSubjects->isEmpty())
                    <p class="small text-muted mb-0">{{ __('dashboard.admin.top_subjects.empty') }}</p>
                @else
                    @php
                        $maxBookings = $topSubjects->max('bookings_count');
                    @endphp
                    <ol class="rank-list list-unstyled mb-0">
                        @foreach ($topSubjects as $subject)
                            <li>
                                <div class="rank-head">
                                    <span class="text-truncate"><i class="bi bi-{{ $subject->icon }} text-muted me-1" aria-hidden="true"></i>{{ $subject->name }}</span>
                                    <span class="rank-value">{{ $subject->bookings_count }}<span class="visually-hidden"> {{ trans_choice('dashboard.admin.top_subjects.unit', $subject->bookings_count) }}</span></span>
                                </div>
                                <div class="rank-track" aria-hidden="true">
                                    <span class="rank-bar" style="width: {{ round($subject->bookings_count / $maxBookings * 100) }}%"></span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-4">
            <section class="card-kt p-4 h-100" aria-labelledby="tutors-heading">
                <h2 class="h5 mb-3" id="tutors-heading">{{ __('dashboard.admin.top_tutors.title') }}</h2>
                @forelse ($topTutors as $tutor)
                    <a href="{{ route('admin.tutors.show', $tutor) }}" class="subject-link mb-2">
                        <x-avatar :user="$tutor->user" :size="36" />
                        <span class="min-w-0 flex-grow-1">
                            <span class="d-block fw-semibold text-truncate">{{ $tutor->user->name }}</span>
                            <span class="d-block small text-muted">{{ trans_choice('browse.card.reviews', $tutor->reviews_count, ['count' => $tutor->reviews_count]) }}</span>
                        </span>
                        <span class="fw-bold text-nowrap"><i class="bi bi-star-fill rating-star me-1" aria-hidden="true"></i>{{ number_format($tutor->reviews_avg_rating, 1) }}</span>
                    </a>
                @empty
                    <p class="small text-muted mb-0">{{ __('dashboard.admin.top_tutors.empty') }}</p>
                @endforelse
            </section>
        </div>
        <div class="col-xl-8">
            <section class="card-kt h-100" aria-labelledby="recent-users-heading">
                <div class="p-4 pb-3 d-flex flex-wrap justify-content-between align-items-baseline gap-2">
                    <h2 class="h5 mb-0" id="recent-users-heading">{{ __('dashboard.admin.recent_users') }}</h2>
                    <a href="{{ route('admin.users.index') }}" class="small fw-semibold link-primary">
                        {{ __('dashboard.admin.users_summary', $users) }}
                    </a>
                </div>
            @if ($recentUsers->isEmpty())
                <div class="empty-state pt-0">
                    <p class="text-muted mb-0">{{ __('dashboard.admin.empty') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('dashboard.admin.table.name') }}</th>
                                <th scope="col" class="d-none d-xxl-table-cell">{{ __('dashboard.admin.table.email') }}</th>
                                <th scope="col">{{ __('dashboard.admin.table.role') }}</th>
                                <th scope="col" class="d-none d-sm-table-cell">{{ __('dashboard.admin.table.joined') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <x-avatar :user="$user" :size="32" />
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                                                <div class="small text-muted text-truncate d-md-none">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-none d-xxl-table-cell text-muted">{{ $user->email }}</td>
                                    <td>
                                        <span class="badge {{ $user->isAdmin() ? 'badge-soft-accent' : ($user->isTutor() ? 'badge-soft' : 'badge-soft-muted') }}">
                                            {{ $user->role->label() }}
                                        </span>
                                    </td>
                                    <td class="d-none d-sm-table-cell text-muted small text-nowrap">{{ $user->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            </section>
        </div>
    </div>
@endsection
