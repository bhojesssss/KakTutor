@extends('layouts.dashboard')

@section('title', __('subjects.title'))
@section('page-title', __('subjects.title'))
@section('page-subtitle', __('subjects.subtitle'))

@section('page-actions')
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> {{ __('subjects.create') }}
    </a>
@endsection

@section('dashboard')
    <div class="card-kt">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.subjects.index') }}" class="filter-bar border-bottom" role="search">
            <div class="row g-2 align-items-center">
                <div class="col-md">
                    <label for="q" class="visually-hidden">{{ __('app.actions.search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                        <input type="search" id="q" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0"
                               placeholder="{{ __('subjects.search_placeholder') }}">
                    </div>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <label for="status" class="visually-hidden">{{ __('app.labels.status') }}</label>
                    <select id="status" name="status" class="form-select" data-auto-submit>
                        <option value="">{{ __('subjects.status_all') }}</option>
                        <option value="active" @selected($status === 'active')>{{ __('app.labels.active') }}</option>
                        <option value="inactive" @selected($status === 'inactive')>{{ __('app.labels.inactive') }}</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-soft flex-fill">{{ __('app.actions.search') }}</button>
                    @if ($isFiltered)
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-light flex-fill">{{ __('app.actions.reset') }}</a>
                    @endif
                </div>
            </div>
        </form>

        @if ($subjects->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-yellow"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
                @if ($isFiltered)
                    <h2 class="h6 mb-1">{{ __('subjects.empty_filtered.title') }}</h2>
                    <p class="text-muted small mb-3">{{ __('subjects.empty_filtered.text') }}</p>
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-light btn-sm">{{ __('app.actions.reset') }}</a>
                @else
                    <h2 class="h6 mb-1">{{ __('subjects.empty.title') }}</h2>
                    <p class="text-muted small mb-3">{{ __('subjects.empty.text') }}</p>
                    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary btn-sm">{{ __('subjects.create') }}</a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('subjects.table.subject') }}</th>
                            <th scope="col" class="d-none d-lg-table-cell">{{ __('subjects.table.description') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell text-center">{{ __('subjects.table.tutors') }}</th>
                            <th scope="col" class="d-none d-md-table-cell text-center">{{ __('subjects.table.bookings') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell">{{ __('app.labels.status') }}</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">{{ __('app.labels.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="subject-icon {{ tone($subject->id) }} @unless ($subject->is_active) is-inactive @endunless" aria-hidden="true">
                                            <i class="bi bi-{{ $subject->icon }}"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-semibold">{{ $subject->name }}</div>
                                            {{-- Di layar kecil, jumlah tutor & status pindah ke bawah nama --}}
                                            <div class="small text-muted d-sm-none">
                                                {{ trans_choice('subjects.tutors_count', $subject->tutor_profiles_count, ['count' => $subject->tutor_profiles_count]) }}
                                                · {{ $subject->is_active ? __('app.labels.active') : __('app.labels.inactive') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell text-muted small" style="max-width: 320px;">
                                    <span class="text-clamp-2">{{ $subject->description ?: '—' }}</span>
                                </td>
                                <td class="d-none d-sm-table-cell text-center">{{ $subject->tutor_profiles_count }}</td>
                                <td class="d-none d-md-table-cell text-center">{{ $subject->bookings_count }}</td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge {{ $subject->is_active ? 'badge-soft-success' : 'badge-soft-muted' }}">
                                        {{ $subject->is_active ? __('app.labels.active') : __('app.labels.inactive') }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-light btn-icon"
                                       title="{{ __('app.actions.edit') }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span class="visually-hidden">{{ __('app.actions.edit') }} {{ $subject->name }}</span>
                                    </a>
                                    @if ($subject->bookings_count > 0)
                                        <span class="d-inline-block" tabindex="0" title="{{ __('subjects.delete.locked') }}">
                                            <button type="button" class="btn btn-icon btn-danger-soft" disabled>
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                                <span class="visually-hidden">{{ __('subjects.delete.locked') }}</span>
                                            </button>
                                        </span>
                                    @else
                                        <button type="button" class="btn btn-icon btn-danger-soft"
                                                title="{{ __('app.actions.delete') }}"
                                                data-delete-url="{{ route('admin.subjects.destroy', $subject) }}"
                                                data-delete-title="{{ __('subjects.delete.title') }}"
                                                data-delete-message="{{ __('subjects.delete.message', ['name' => $subject->name]) }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                            <span class="visually-hidden">{{ __('app.actions.delete') }} {{ $subject->name }}</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($subjects->hasPages())
                <div class="pagination-wrap">{{ $subjects->links() }}</div>
            @endif
        @endif
    </div>
@endsection
