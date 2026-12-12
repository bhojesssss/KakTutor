@extends('layouts.dashboard')

@section('title', __('bookings.admin.title'))
@section('page-title', __('bookings.admin.title'))
@section('page-subtitle', __('bookings.admin.subtitle'))

@section('dashboard')
    <div class="card-kt">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="filter-bar border-bottom" role="search">
            <div class="row g-2">
                <div class="col-md">
                    <label for="q" class="visually-hidden">{{ __('app.actions.search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                        <input type="search" id="q" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0"
                               placeholder="{{ __('bookings.admin.search_placeholder') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="status" class="visually-hidden">{{ __('app.labels.status') }}</label>
                    <select id="status" name="status" class="form-select" data-auto-submit>
                        <option value="">{{ __('bookings.admin.all_status') }}</option>
                        @foreach (\App\Enums\BookingStatus::cases() as $option)
                            <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-soft flex-fill">{{ __('app.actions.search') }}</button>
                    @if ($search !== '' || $status)
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-light flex-fill">{{ __('app.actions.reset') }}</a>
                    @endif
                </div>
            </div>
        </form>

        @if ($bookings->isEmpty() && ($search !== '' || $status))
            @include('partials.empty-search', ['search' => $search, 'resetUrl' => route('admin.bookings.index')])
        @elseif ($bookings->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-blue"><i class="bi bi-journal-x" aria-hidden="true"></i></span>
                <h2 class="h6 mb-0">{{ __('bookings.admin.empty') }}</h2>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('bookings.admin.table.booking') }}</th>
                            <th scope="col" class="d-none d-md-table-cell">{{ __('bookings.admin.table.student') }}</th>
                            <th scope="col" class="d-none d-lg-table-cell">{{ __('bookings.admin.table.tutor') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell text-end">{{ __('bookings.admin.table.total') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell">{{ __('bookings.admin.table.status') }}</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">{{ __('app.labels.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-nowrap">{{ $booking->code }}</div>
                                    <div class="small text-muted">{{ $booking->subject->name }} · {{ trans_choice('bookings.sessions', $booking->session_count, ['count' => $booking->session_count]) }}</div>
                                    <div class="small text-muted d-md-none">{{ $booking->student->name }} → {{ $booking->tutorProfile->user->name }}</div>
                                    <div class="d-sm-none mt-1">
                                        <span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span>
                                        <span class="small ms-1">{{ rupiah($booking->total_price) }}</span>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <div class="d-flex align-items-center gap-2">
                                        <x-avatar :user="$booking->student" :size="32" />
                                        <span>{{ $booking->student->name }}</span>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $booking->tutorProfile->user->name }}</td>
                                <td class="d-none d-sm-table-cell text-end text-nowrap">{{ rupiah($booking->total_price) }}</td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-light">
                                        {{ __('app.actions.view') }}<span class="visually-hidden"> {{ $booking->code }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="pagination-wrap">{{ $bookings->links() }}</div>
            @endif
        @endif
    </div>
@endsection
