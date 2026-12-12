@extends('layouts.app')

@php
    $user = $tutor->user;
    $rating = $tutor->reviews_avg_rating ? number_format($tutor->reviews_avg_rating, 1) : null;
    $viewer = auth()->user();
@endphp

@section('title', $user->name.' · '.__('browse.title'))

@section('content')
    <div class="container-xxl py-4 py-lg-5 has-book-bar">
        <a href="{{ route('tutors.index') }}" class="link-primary small fw-semibold d-inline-block mb-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('browse.show.back') }}
        </a>

        <div class="row g-4">
            {{-- Profil tutor --}}
            <div class="col-lg-7">
                <section class="card-kt profile-card {{ tone($user->id) }} mb-4" aria-labelledby="tutor-name">
                    <div class="profile-cover" aria-hidden="true">
                        <span class="shape shape-circle cv-1"></span>
                        <span class="shape shape-pill cv-2"></span>
                        <span class="shape shape-circle cv-3"></span>
                    </div>
                    <div class="profile-body">
                    <div class="profile-head d-flex flex-column flex-sm-row gap-3 align-items-sm-end mb-3">
                        <x-avatar :user="$user" :size="88" />
                        <div class="min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h1 class="h3 mb-0" id="tutor-name">{{ $user->name }}</h1>
                                <span class="badge badge-soft"><i class="bi bi-patch-check-fill me-1" aria-hidden="true"></i>{{ __('browse.show.verified') }}</span>
                            </div>
                            <div class="text-muted">{{ $tutor->education }}</div>
                            <div class="small mt-1">
                                @if ($rating)
                                    <x-stars :rating="$tutor->reviews_avg_rating" class="rating-star" />
                                    <span class="fw-semibold ms-1">{{ $rating }}</span>
                                    <span class="text-muted">({{ trans_choice('browse.card.reviews', $tutor->reviews_count, ['count' => $tutor->reviews_count]) }})</span>
                                    <span class="text-muted">· {{ trans_choice('browse.show.completed_sessions', $tutor->completed_bookings_count, ['count' => $tutor->completed_bookings_count]) }}</span>
                                @else
                                    <span class="badge badge-soft-info">{{ __('browse.card.new_tutor') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <p class="lead-headline">“{{ $tutor->headline }}”</p>

                    <h2 class="h6 section-label mt-4">{{ __('browse.show.about') }}</h2>
                    <p class="bio-text mb-0">{{ $tutor->bio }}</p>
                    </div>
                </section>

                <section class="card-kt p-4 mb-4" aria-labelledby="sec-details">
                    <h2 class="h6 section-label" id="sec-details">{{ __('browse.show.details') }}</h2>
                    <dl class="detail-list mb-4">
                        <dt>{{ __('browse.show.price') }}</dt>
                        <dd>{{ rupiah($tutor->price_per_session) }}</dd>
                        <dt>{{ __('browse.show.duration') }}</dt>
                        <dd>{{ duration_label($tutor->session_duration) }}</dd>
                        <dt>{{ __('browse.show.mode') }}</dt>
                        <dd><i class="bi bi-{{ $tutor->teaching_mode->icon() }} me-1 text-primary" aria-hidden="true"></i>{{ $tutor->teaching_mode->label() }}</dd>
                        @if ($tutor->location)
                            <dt>{{ __('browse.show.location') }}</dt>
                            <dd>{{ $tutor->location }}</dd>
                        @endif
                    </dl>

                    @if ($tutor->subjects->isNotEmpty())
                        <h3 class="h6 section-label">{{ __('browse.show.subjects') }}</h3>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($tutor->subjects as $item)
                                <a href="{{ route('tutors.index', ['subject' => $item->slug]) }}" class="subject-pill {{ tone($item->id) }}">
                                    <i class="bi bi-{{ $item->icon }}" aria-hidden="true"></i> {{ $item->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="card-kt p-4" aria-labelledby="sec-reviews">
                    <h2 class="h6 section-label" id="sec-reviews">{{ __('browse.show.reviews_title') }}</h2>
                    @if ($tutor->reviews_count > 0)
                        <div class="pb-3 mb-1 border-bottom">
                            @include('reviews._summary', [
                                'average' => $tutor->reviews_avg_rating,
                                'count' => $tutor->reviews_count,
                                'distribution' => $distribution,
                            ])
                        </div>
                    @endif
                    @forelse ($reviews as $review)
                        <article class="review-item">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <x-avatar :user="$review->student" :size="32" />
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-semibold small">{{ $review->student->name }}</div>
                                    <div class="small text-muted">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                                <x-stars :rating="$review->rating" class="rating-star small" />
                            </div>
                            @if ($review->comment)
                                <p class="mb-0 small">{{ $review->comment }}</p>
                            @endif
                        </article>
                    @empty
                        <p class="text-muted small mb-0">{{ __('browse.show.no_reviews', ['name' => $user->name]) }}</p>
                    @endforelse
                    @if (! $showAllReviews && $tutor->reviews_count > $reviews->count())
                        <a href="{{ request()->fullUrlWithQuery(['all_reviews' => 1]) }}#sec-reviews" class="btn btn-light btn-sm mt-3">
                            {{ __('browse.show.all_reviews', ['count' => $tutor->reviews_count]) }}
                        </a>
                    @endif
                </section>
            </div>

            {{-- Panel booking --}}
            <div class="col-lg-5">
                <aside class="card-kt p-4 sidebar-sticky booking-panel" id="booking" aria-labelledby="booking-heading">
                    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-3">
                        <h2 class="h5 mb-0" id="booking-heading">{{ __('browse.booking.title') }}</h2>
                        <div>
                            <span class="tutor-price">{{ rupiah($tutor->price_per_session) }}</span>
                            <span class="small text-muted">{{ __('browse.card.per_session') }}</span>
                        </div>
                    </div>

                    @if ($slotDays->isEmpty())
                        <div class="empty-state px-0 py-4">
                            <span class="empty-icon tone-red"><i class="bi bi-calendar-x" aria-hidden="true"></i></span>
                            <h3 class="h6 mb-1">{{ __('browse.booking.no_slots_title') }}</h3>
                            <p class="text-muted small mb-0">{{ __('browse.booking.no_slots_text', ['days' => \App\Http\Controllers\TutorBrowseController::SLOT_WINDOW_DAYS]) }}</p>
                        </div>
                    @elseif (! $viewer || ! $viewer->isStudent())
                        {{-- Tamu / bukan murid: tampilkan slot saja --}}
                        @include('tutors._slot-preview', ['slotDays' => $slotDays])

                        @guest
                            <div class="callout callout-info mt-3">
                                <i class="bi bi-person-lock callout-icon" aria-hidden="true"></i>
                                <div>
                                    <div class="fw-bold">{{ __('browse.booking.guest_title') }}</div>
                                    <p class="mb-2 small">{{ __('browse.booking.guest_text') }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">{{ __('browse.booking.guest_login') }}</a>
                                        <a href="{{ route('register', ['role' => 'student']) }}" class="btn btn-light btn-sm">{{ __('browse.booking.guest_register') }}</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="callout callout-warning mt-3 small">
                                <i class="bi bi-info-circle callout-icon" aria-hidden="true"></i>
                                <div>{{ __('browse.booking.wrong_role') }}</div>
                            </div>
                        @endguest
                    @else
                        @include('tutors._booking-form')
                    @endif
                </aside>
            </div>
        </div>
    </div>

    {{-- HP: tombol pintas ke panel booking yang ada di bagian bawah halaman --}}
    <div class="mobile-book-bar d-lg-none">
        <div class="min-w-0">
            <span class="tutor-price">{{ rupiah($tutor->price_per_session) }}</span>
            <span class="small text-muted">{{ __('browse.card.per_session') }}</span>
        </div>
        <a href="#booking" class="btn btn-primary">{{ __('browse.booking.title') }}</a>
    </div>
@endsection
