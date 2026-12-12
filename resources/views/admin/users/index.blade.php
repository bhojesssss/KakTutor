@extends('layouts.dashboard')

@section('title', __('users.title'))
@section('page-title', __('users.title'))
@section('page-subtitle', __('users.subtitle'))

@section('page-actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1" aria-hidden="true"></i> {{ __('users.create') }}
    </a>
@endsection

@section('dashboard')
    @php
        $tabs = ['' => __('app.labels.all')] + collect(\App\Enums\UserRole::cases())
            ->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all();
        $currentRole = $role?->value ?? '';
    @endphp

    <div class="card-kt">
        <div class="filter-bar border-bottom">
            {{-- Tab filter peran --}}
            <nav aria-label="{{ __('users.roles_filter') }}">
                <ul class="nav nav-pills-kt mb-3">
                    @foreach ($tabs as $value => $label)
                        @php
                            $count = $value === '' ? $roleCounts->sum() : ($roleCounts[$value] ?? 0);
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link @if ($currentRole === $value) active @endif"
                               href="{{ route('admin.users.index', array_filter(['role' => $value, 'q' => $search])) }}"
                               @if ($currentRole === $value) aria-current="page" @endif>
                                {{ $label }}<span class="count">{{ $count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            {{-- Pencarian --}}
            <form method="GET" action="{{ route('admin.users.index') }}" role="search">
                @if ($currentRole !== '')
                    <input type="hidden" name="role" value="{{ $currentRole }}">
                @endif
                <div class="row g-2">
                    <div class="col-md">
                        <label for="q" class="visually-hidden">{{ __('app.actions.search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                            <input type="search" id="q" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0"
                                   placeholder="{{ __('users.search_placeholder') }}">
                        </div>
                    </div>
                    <div class="col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-soft flex-fill">{{ __('app.actions.search') }}</button>
                        @if ($isFiltered)
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light flex-fill">{{ __('app.actions.reset') }}</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if ($users->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-blue"><i class="bi bi-people" aria-hidden="true"></i></span>
                @if ($isFiltered)
                    <h2 class="h6 mb-1">{{ __('users.empty_filtered.title') }}</h2>
                    <p class="text-muted small mb-3">{{ __('users.empty_filtered.text') }}</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">{{ __('app.actions.reset') }}</a>
                @else
                    <h2 class="h6 mb-1">{{ __('users.empty.title') }}</h2>
                    <p class="text-muted small mb-0">{{ __('users.empty.text') }}</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('users.table.user') }}</th>
                            <th scope="col" class="d-none d-lg-table-cell">{{ __('users.table.phone') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell">{{ __('users.table.role') }}</th>
                            <th scope="col" class="d-none d-md-table-cell">{{ __('users.table.joined') }}</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">{{ __('app.labels.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @php
                                $isSelf = $user->is(auth()->user());
                                $hasHistory = $user->bookings_count > 0 || ($user->tutorProfile?->bookings_count ?? 0) > 0;
                                $lockReason = $isSelf ? __('users.delete.locked_self') : ($hasHistory ? __('users.delete.locked_history') : null);
                                $roleBadge = $user->isAdmin() ? 'badge-soft-accent' : ($user->isTutor() ? 'badge-soft' : 'badge-soft-muted');
                                $tutorStatus = $user->isTutor()
                                    ? ($user->tutorProfile?->status->label() ?? __('users.no_tutor_profile'))
                                    : null;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <x-avatar :user="$user" :size="36" />
                                        <div class="min-w-0">
                                            <div class="fw-semibold">
                                                {{ $user->name }}
                                                @if ($isSelf)
                                                    <span class="badge badge-soft-muted ms-1">{{ __('app.labels.you') }}</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted text-break">{{ $user->email }}</div>
                                            {{-- Di layar kecil, kolom peran disembunyikan dan badge-nya pindah ke sini --}}
                                            <div class="d-sm-none mt-1">
                                                <span class="badge {{ $roleBadge }}">{{ $user->role->label() }}</span>
                                                @if ($tutorStatus)
                                                    <span class="small text-muted ms-1">{{ $tutorStatus }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell text-muted text-nowrap">{{ $user->phone ?: '—' }}</td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge {{ $roleBadge }}">{{ $user->role->label() }}</span>
                                    @if ($tutorStatus)
                                        <div class="small text-muted mt-1">{{ $tutorStatus }}</div>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell text-muted small">
                                    <span title="{{ $user->created_at->translatedFormat('d M Y H:i') }}">{{ $user->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-light btn-icon" title="{{ __('app.actions.edit') }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span class="visually-hidden">{{ __('app.actions.edit') }} {{ $user->name }}</span>
                                    </a>
                                    @if ($lockReason)
                                        <span class="d-inline-block" tabindex="0" title="{{ $lockReason }}">
                                            <button type="button" class="btn btn-icon btn-danger-soft" disabled>
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                                <span class="visually-hidden">{{ $lockReason }}</span>
                                            </button>
                                        </span>
                                    @else
                                        <button type="button" class="btn btn-icon btn-danger-soft" title="{{ __('app.actions.delete') }}"
                                                data-delete-url="{{ route('admin.users.destroy', $user) }}"
                                                data-delete-title="{{ __('users.delete.title') }}"
                                                data-delete-message="{{ __('users.delete.message', ['name' => $user->name]) }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                            <span class="visually-hidden">{{ __('app.actions.delete') }} {{ $user->name }}</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="pagination-wrap">{{ $users->links() }}</div>
            @endif
        @endif
    </div>
@endsection
