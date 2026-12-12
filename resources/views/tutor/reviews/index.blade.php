@extends('layouts.dashboard')

@section('title', __('reviews.tutor.title'))
@section('page-title', __('reviews.tutor.title'))
@section('page-subtitle', __('reviews.tutor.subtitle'))

@section('dashboard')
    <section class="card-kt p-4 mb-4" aria-labelledby="sec-summary">
        <h2 class="h6 section-label" id="sec-summary">{{ __('reviews.summary.title') }}</h2>
        @include('reviews._summary', [
            'average' => $average,
            'count' => $count,
            'distribution' => $distribution,
            'filterUrl' => fn (int $stars) => route('tutor.reviews.index', ['rating' => $stars]),
            'active' => $rating,
        ])
    </section>

    <section class="card-kt" aria-labelledby="sec-list">
        <div class="filter-bar border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="h6 mb-0" id="sec-list">{{ __('reviews.tutor.filter') }}</h2>
            <ul class="nav nav-pills-kt">
                <li class="nav-item">
                    <a class="nav-link @if (! $rating) active @endif" href="{{ route('tutor.reviews.index') }}" @if (! $rating) aria-current="page" @endif>
                        {{ __('reviews.tutor.all') }}<span class="count">{{ $count }}</span>
                    </a>
                </li>
                @foreach ($distribution as $stars => $n)
                    <li class="nav-item">
                        <a class="nav-link @if ($rating === $stars) active @endif" href="{{ route('tutor.reviews.index', ['rating' => $stars]) }}"
                           @if ($rating === $stars) aria-current="page" @endif>
                            {{ $stars }} <i class="bi bi-star-fill" aria-hidden="true"></i><span class="visually-hidden">{{ trans_choice('reviews.stars', $stars, ['count' => $stars]) }}</span><span class="count">{{ $n }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($reviews->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-yellow"><i class="bi bi-chat-square-heart" aria-hidden="true"></i></span>
                <h3 class="h6 mb-1">{{ $rating ? __('reviews.tutor.empty_filtered') : __('reviews.tutor.empty') }}</h3>
                @unless ($rating)
                    <p class="text-muted small mb-0">{{ __('reviews.tutor.empty_text') }}</p>
                @endunless
            </div>
        @else
            <ul class="list-unstyled mb-0">
                @foreach ($reviews as $review)
                    <li class="review-row">
                        <x-avatar :user="$review->student" :size="40" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="fw-bold">{{ $review->student->name }}</span>
                                <span class="small text-muted">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <x-stars :rating="$review->rating" class="rating-star small" />
                                <a href="{{ route('tutor.bookings.show', $review->booking_id) }}" class="small link-primary">
                                    {{ $review->booking->subject->name }} · {{ $review->booking->code }}
                                </a>
                            </div>
                            @if ($review->comment)
                                <p class="mb-0">{{ $review->comment }}</p>
                            @else
                                <p class="mb-0 small text-muted fst-italic">{{ __('reviews.tutor.no_comment') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($reviews->hasPages())
                <div class="p-3 border-top">{{ $reviews->links() }}</div>
            @endif
        @endif
    </section>
@endsection
