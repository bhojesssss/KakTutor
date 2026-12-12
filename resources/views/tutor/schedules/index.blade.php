@extends('layouts.dashboard')

@section('title', __('schedules.title'))
@section('page-title', __('schedules.title'))
@section('page-subtitle', __('schedules.subtitle'))

@section('page-actions')
    <a href="{{ route('tutor.schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i> {{ __('schedules.create') }}
    </a>
@endsection

@section('dashboard')
    @php
        $statCards = [
            ['key' => 'open', 'icon' => 'calendar-check', 'tone' => 'green'],
            ['key' => 'booked', 'icon' => 'person-check', 'tone' => 'blue'],
            ['key' => 'this_week', 'icon' => 'lightning-charge', 'tone' => 'yellow'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($statCards as $card)
            <div class="col-4">
                <div class="card-kt stat-card tone-{{ $card['tone'] }} d-flex align-items-center gap-3">
                    <span class="stat-icon flex-shrink-0 d-none d-md-grid">
                        <i class="bi bi-{{ $card['icon'] }}" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="stat-value">{{ $stats[$card['key']] }}</div>
                        <div class="stat-label">{{ __('schedules.stats.'.$card['key']) }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card-kt">
        <div class="filter-bar border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <nav aria-label="{{ __('schedules.tabs_label') }}">
                <ul class="nav nav-pills-kt">
                    @foreach (['upcoming', 'past'] as $value)
                        <li class="nav-item">
                            <a class="nav-link @if ($tab === $value) active @endif"
                               href="{{ route('tutor.schedules.index', $value === 'past' ? ['tab' => 'past'] : []) }}"
                               @if ($tab === $value) aria-current="page" @endif>
                                {{ __('schedules.tabs.'.$value) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <span class="small text-muted">
                <i class="bi bi-clock me-1" aria-hidden="true"></i>{{ duration_label($profile->session_duration) }} / {{ __('app.labels.session') }}
            </span>
        </div>

        @if ($days->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-green"><i class="bi bi-calendar-week" aria-hidden="true"></i></span>
                <h2 class="h6 mb-1">{{ __('schedules.empty.'.$tab.'.title') }}</h2>
                <p class="text-muted small mb-3">{{ __('schedules.empty.'.$tab.'.text') }}</p>
                @if ($tab === 'upcoming')
                    <a href="{{ route('tutor.schedules.create') }}" class="btn btn-primary btn-sm">{{ __('schedules.create') }}</a>
                @endif
            </div>
        @else
            @foreach ($days as $date => $daySlots)
                @php
                    $day = $daySlots->first()->date;
                    $relative = $day->isToday() ? __('schedules.today') : ($day->isTomorrow() ? __('schedules.tomorrow') : null);
                @endphp
                <section class="slot-day" aria-label="{{ $day->translatedFormat('l, d F Y') }}">
                    <div class="slot-day-header">
                        <span>
                            @if ($relative)
                                <span class="text-primary">{{ $relative }}</span> ·
                            @endif
                            {{ $day->translatedFormat('l, d F Y') }}
                        </span>
                        <span class="small text-muted fw-normal">{{ trans_choice('schedules.slots_count', $daySlots->count(), ['count' => $daySlots->count()]) }}</span>
                    </div>

                    @foreach ($daySlots as $slot)
                        @php
                            $booking = $slot->booking;
                            $past = $tab === 'past';
                            $statusKey = $booking ? ($past ? 'done' : 'booked') : ($past ? 'expired' : 'open');
                            $badge = ['open' => 'badge-soft-success', 'booked' => 'badge-soft', 'done' => 'badge-soft', 'expired' => 'badge-soft-muted'][$statusKey];
                        @endphp
                        <div class="slot-row @if ($booking) is-booked @endif @if ($past) is-past @endif">
                            <span class="slot-time">{{ $slot->timeRange() }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <span class="badge {{ $badge }}">{{ __('schedules.status.'.$statusKey) }}</span>
                                @if ($booking)
                                    <div class="small mt-1 text-truncate">
                                        <a href="{{ route('tutor.bookings.show', $booking) }}" class="link-primary">
                                            {{ __('schedules.booked_by', ['name' => $booking->student->name, 'subject' => $booking->subject->name]) }}
                                        </a>
                                        <span class="text-muted">· {{ $booking->status->label() }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="text-nowrap">
                                @if (! $past && ! $booking)
                                    <a href="{{ route('tutor.schedules.edit', $slot) }}" class="btn btn-light btn-icon" title="{{ __('app.actions.edit') }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span class="visually-hidden">{{ __('app.actions.edit') }} {{ $slot->timeRange() }}</span>
                                    </a>
                                @endif
                                @if ($booking && $past)
                                    {{-- Sesi yang sudah terlaksana: tidak ada aksi --}}
                                @elseif ($booking)
                                    <span class="d-inline-block" tabindex="0" title="{{ __('schedules.delete.locked') }}">
                                        <button type="button" class="btn btn-icon btn-danger-soft" disabled>
                                            <i class="bi bi-lock" aria-hidden="true"></i>
                                            <span class="visually-hidden">{{ __('schedules.delete.locked') }}</span>
                                        </button>
                                    </span>
                                @else
                                    <button type="button" class="btn btn-icon btn-danger-soft" title="{{ __('app.actions.delete') }}"
                                            data-delete-url="{{ route('tutor.schedules.destroy', $slot) }}"
                                            data-delete-title="{{ __('schedules.delete.title') }}"
                                            data-delete-message="{{ __('schedules.delete.message', ['date' => $day->translatedFormat('l, d M'), 'time' => $slot->timeRange()]) }}">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                        <span class="visually-hidden">{{ __('app.actions.delete') }} {{ $slot->timeRange() }}</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endforeach

            @if ($slots->hasPages())
                <div class="pagination-wrap">{{ $slots->links() }}</div>
            @endif
        @endif
    </div>
@endsection
