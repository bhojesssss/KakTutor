@extends('layouts.app')

@section('title', $subject ? __('browse.title').' · '.$subject->name : __('browse.title'))

@section('content')
    <section class="browse-hero">
        <div class="shapes" aria-hidden="true">
            <span class="shape shape-circle tone-blue shape-a"></span>
            <span class="shape shape-pill tone-yellow shape-b"></span>
            <span class="shape shape-circle tone-red shape-c"></span>
            <span class="shape shape-quarter tone-green shape-d"></span>
        </div>
        <div class="container-xxl">
            <h1 class="browse-title">{{ __('browse.title') }}</h1>
            <p class="text-muted mb-0">{{ __('browse.subtitle') }}</p>
        </div>
    </section>

    <div class="container-xxl py-4 py-lg-5">
        <div class="row g-4">
            {{-- Filter --}}
            <aside class="col-lg-3" aria-label="{{ __('browse.filters.title') }}">
                <button class="btn btn-light w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel"
                        aria-expanded="false" aria-controls="filterPanel">
                    <i class="bi bi-sliders me-1" aria-hidden="true"></i> {{ __('browse.filters.show') }}
                </button>
                <div class="collapse d-lg-block mt-3 mt-lg-0" id="filterPanel">
                    <form method="GET" action="{{ route('tutors.index') }}" id="filterForm" class="card-kt p-3 sidebar-sticky" role="search">
                        <div class="mb-3">
                            <label for="q" class="form-label">{{ __('browse.filters.search') }}</label>
                            <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control"
                                   placeholder="{{ __('browse.filters.search_placeholder') }}">
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">{{ __('browse.filters.subject') }}</label>
                            <select id="subject" name="subject" class="form-select">
                                <option value="">{{ __('browse.filters.all_subjects') }}</option>
                                @foreach ($subjects as $option)
                                    <option value="{{ $option->slug }}" @selected($subject?->id === $option->id)>
                                        {{ $option->name }} ({{ $option->tutor_profiles_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <fieldset class="mb-3">
                            <legend class="form-label fs-6">{{ __('browse.filters.mode') }}</legend>
                            @foreach (['' => __('browse.filters.any_mode'), 'online' => __('enums.teaching_mode.online'), 'offline' => __('enums.teaching_mode.offline')] as $value => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode" id="mode-{{ $value ?: 'any' }}" value="{{ $value }}"
                                           @checked($filters['mode'] === $value)>
                                    <label class="form-check-label" for="mode-{{ $value ?: 'any' }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </fieldset>

                        <div class="mb-3">
                            <label for="price" class="form-label">{{ __('browse.filters.price') }}</label>
                            <select id="price" name="price" class="form-select">
                                <option value="">{{ __('browse.filters.any_price') }}</option>
                                @foreach (\App\Http\Controllers\TutorBrowseController::PRICE_OPTIONS as $price)
                                    <option value="{{ $price }}" @selected($filters['price'] === $price)>
                                        {{ __('browse.filters.price_option', ['price' => rupiah($price)]) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">{{ __('browse.filters.apply') }}</button>
                            @if ($isFiltered)
                                <a href="{{ route('tutors.index') }}" class="btn btn-light">{{ __('browse.filters.reset') }}</a>
                            @endif
                        </div>
                    </form>
                </div>
            </aside>

            {{-- Hasil --}}
            <div class="col-lg-9">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <p class="mb-0 fw-semibold" role="status">
                        {{ trans_choice('browse.results', $tutors->total(), ['count' => $tutors->total()]) }}
                        @if ($subject)
                            <span class="text-muted fw-normal">{{ __('browse.results_for', ['subject' => $subject->name]) }}</span>
                        @endif
                    </p>
                    <form method="GET" action="{{ route('tutors.index') }}" class="d-flex align-items-center gap-2">
                        @foreach (collect($filters)->except('sort')->filter() as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label for="sort" class="small text-muted text-nowrap">{{ __('browse.filters.sort') }}</label>
                        <select id="sort" name="sort" class="form-select form-select-sm" data-auto-submit>
                            @foreach (\App\Http\Controllers\TutorBrowseController::SORTS as $sort)
                                <option value="{{ $sort }}" @selected($filters['sort'] === $sort)>{{ __('browse.sorts.'.$sort) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if ($tutors->isEmpty())
                    <div class="card-kt empty-state">
                        <span class="empty-icon tone-blue"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <h2 class="h6 mb-1">{{ __('browse.empty.title') }}</h2>
                        <p class="text-muted small mb-3">{{ __('browse.empty.text') }}</p>
                        <a href="{{ route('tutors.index') }}" class="btn btn-light btn-sm">{{ __('browse.filters.reset') }}</a>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($tutors as $tutor)
                            <div class="col-md-6 col-xl-4">
                                @include('tutors._card', ['tutor' => $tutor, 'subject' => $subject])
                            </div>
                        @endforeach
                    </div>

                    @if ($tutors->hasPages())
                        <div class="mt-4">{{ $tutors->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
