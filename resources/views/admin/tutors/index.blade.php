@extends('layouts.dashboard')

@section('title', __('tutors.title'))
@section('page-title', __('tutors.title'))
@section('page-subtitle', __('tutors.subtitle'))

@section('dashboard')
    @php
        $current = $status?->value ?? 'all';
        $tabs = ['pending', 'approved', 'rejected', 'all'];
    @endphp

    <div class="card-kt">
        <div class="filter-bar border-bottom">
            <nav aria-label="{{ __('tutors.status_filter') }}">
                <ul class="nav nav-pills-kt mb-3">
                    @foreach ($tabs as $tab)
                        @php
                            $count = $tab === 'all' ? $statusCounts->sum() : ($statusCounts[$tab] ?? 0);
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link @if ($current === $tab) active @endif"
                               href="{{ route('admin.tutors.index', array_filter(['status' => $tab, 'q' => $search])) }}"
                               @if ($current === $tab) aria-current="page" @endif>
                                {{ __('tutors.tabs.'.$tab) }}<span class="count">{{ $count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form method="GET" action="{{ route('admin.tutors.index') }}" role="search">
                <input type="hidden" name="status" value="{{ $current }}">
                <div class="row g-2">
                    <div class="col-md">
                        <label for="q" class="visually-hidden">{{ __('app.actions.search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                            <input type="search" id="q" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0"
                                   placeholder="{{ __('tutors.search_placeholder') }}">
                        </div>
                    </div>
                    <div class="col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-soft flex-fill">{{ __('app.actions.search') }}</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.tutors.index', ['status' => $current]) }}" class="btn btn-light flex-fill">{{ __('app.actions.reset') }}</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if ($tutors->isEmpty())
            @php
                $emptyKey = $current === 'pending' && $search === '' ? 'pending' : 'default';
            @endphp
            @if ($search !== '')
                @include('partials.empty-search', ['search' => $search, 'resetUrl' => route('admin.tutors.index', ['status' => $current])])
            @else
                <div class="empty-state">
                    <span class="empty-icon tone-green"><i class="bi bi-{{ $emptyKey === 'pending' ? 'check2-all' : 'person-video3' }}" aria-hidden="true"></i></span>
                    <h2 class="h6 mb-1">{{ __('tutors.empty.'.$emptyKey.'.title') }}</h2>
                    <p class="text-muted small mb-0">{{ __('tutors.empty.'.$emptyKey.'.text') }}</p>
                </div>
            @endif
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('tutors.table.tutor') }}</th>
                            <th scope="col" class="d-none d-lg-table-cell">{{ __('tutors.table.subjects') }}</th>
                            <th scope="col" class="d-none d-md-table-cell text-end">{{ __('tutors.table.price') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell">{{ __('app.labels.status') }}</th>
                            <th scope="col" class="d-none d-xl-table-cell">{{ __('tutors.table.updated') }}</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">{{ __('app.labels.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tutors as $tutor)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <x-avatar :user="$tutor->user" :size="40" />
                                        <div class="min-w-0">
                                            <div class="fw-semibold">{{ $tutor->user->name }}</div>
                                            <div class="small text-muted">{{ $tutor->education }}</div>
                                            <div class="d-sm-none mt-1">
                                                <span class="badge {{ $tutor->status->badgeClass() }}">{{ $tutor->status->label() }}</span>
                                                <span class="small text-muted ms-1">{{ rupiah($tutor->price_per_session) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell small">
                                    {{ $tutor->subjects->take(2)->pluck('name')->join(', ') }}
                                    @if ($tutor->subjects->count() > 2)
                                        <span class="text-muted">{{ __('tutors.more_subjects', ['count' => $tutor->subjects->count() - 2]) }}</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell text-end text-nowrap">{{ rupiah($tutor->price_per_session) }}</td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge {{ $tutor->status->badgeClass() }}">{{ $tutor->status->label() }}</span>
                                </td>
                                <td class="d-none d-xl-table-cell text-muted small">{{ $tutor->updated_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.tutors.show', $tutor) }}"
                                       class="btn btn-sm {{ $tutor->isPending() ? 'btn-primary' : 'btn-light' }}">
                                        {{ __('tutors.review') }}<span class="visually-hidden"> {{ $tutor->user->name }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tutors->hasPages())
                <div class="pagination-wrap">{{ $tutors->links() }}</div>
            @endif
        @endif
    </div>
@endsection
