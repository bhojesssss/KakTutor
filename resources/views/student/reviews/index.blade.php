@extends('layouts.dashboard')

@section('title', __('reviews.title'))
@section('page-title', __('reviews.title'))
@section('page-subtitle', __('reviews.subtitle'))

@section('dashboard')
    @if ($awaiting->isNotEmpty())
        <section class="card-kt mb-4" aria-labelledby="sec-awaiting">
            <div class="p-4 pb-2">
                <h2 class="h5 mb-1" id="sec-awaiting">{{ __('reviews.pending.title') }}</h2>
                <p class="small text-muted mb-0">{{ __('reviews.pending.text') }}</p>
            </div>
            <ul class="list-unstyled mb-0">
                @foreach ($awaiting as $booking)
                    <li class="booking-row">
                        <x-avatar :user="$booking->tutorProfile->user" :size="40" class="d-none d-sm-inline-flex" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-bold">{{ $booking->subject->name }}</div>
                            <div class="small text-muted">
                                {{ __('bookings.with_tutor', ['name' => $booking->tutorProfile->user->name]) }}
                                @if ($booking->completed_at)
                                    · {{ __('reviews.pending.finished_on', ['date' => $booking->completed_at->translatedFormat('d M Y')]) }}
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('student.bookings.show', $booking) }}#review" class="btn btn-accent btn-sm flex-shrink-0">
                            <i class="bi bi-star me-1" aria-hidden="true"></i>{{ __('reviews.pending.write') }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="card-kt" aria-labelledby="sec-written">
        <div class="p-4 pb-2">
            <h2 class="h5 mb-0" id="sec-written">{{ __('reviews.written') }}</h2>
        </div>

        @if ($reviews->isEmpty())
            <div class="empty-state">
                <span class="empty-icon tone-yellow"><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
                <h3 class="h6 mb-1">{{ __('reviews.empty.title') }}</h3>
                <p class="text-muted small mb-0 mx-auto" style="max-width: 26rem;">{{ __('reviews.empty.text') }}</p>
            </div>
        @else
            <ul class="list-unstyled mb-0">
                @foreach ($reviews as $review)
                    <li class="review-row">
                        <x-avatar :user="$review->tutorProfile->user" :size="40" class="d-none d-sm-inline-flex" />
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="fw-bold">{{ $review->tutorProfile->user->name }}</span>
                                <x-stars :rating="$review->rating" class="rating-star small" />
                            </div>
                            <div class="small text-muted mb-1">
                                {{ $review->booking->subject->name }} · {{ $review->created_at->translatedFormat('d M Y') }}
                            </div>
                            @if ($review->comment)
                                <p class="mb-0 small">{{ $review->comment }}</p>
                            @endif
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="{{ route('student.reviews.edit', $review) }}" class="btn btn-light btn-sm" title="{{ __('reviews.edit') }}">
                                <i class="bi bi-pencil" aria-hidden="true"></i><span class="visually-hidden">{{ __('reviews.edit') }} {{ $review->tutorProfile->user->name }}</span>
                            </a>
                            <button type="button" class="btn btn-light btn-sm text-danger" title="{{ __('reviews.delete') }}"
                                    data-bs-toggle="modal" data-bs-target="#deleteReview-{{ $review->id }}">
                                <i class="bi bi-trash3" aria-hidden="true"></i><span class="visually-hidden">{{ __('reviews.delete') }} {{ $review->tutorProfile->user->name }}</span>
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($reviews->hasPages())
                <div class="p-3 border-top">{{ $reviews->links() }}</div>
            @endif
        @endif
    </section>

    @foreach ($reviews as $review)
        @include('reviews._delete-modal', ['review' => $review])
    @endforeach
@endsection
