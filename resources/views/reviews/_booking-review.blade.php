{{-- Ulasan murid untuk satu booking (dilihat tutor/admin). Variabel: $booking --}}
@if ($booking->isStatus(\App\Enums\BookingStatus::Completed))
    <section class="card-kt p-4 mt-4" aria-labelledby="sec-booking-review">
        <h2 class="h6 section-label" id="sec-booking-review">{{ __('reviews.booking_review') }}</h2>
        @if ($review = $booking->review)
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <x-stars :rating="$review->rating" class="rating-star" />
                <span class="fw-semibold">{{ __('reviews.rating_labels.'.$review->rating) }}</span>
                <span class="small text-muted">· {{ $review->created_at->translatedFormat('d M Y') }}</span>
            </div>
            @if ($review->comment)
                <p class="mb-0 bio-text">{{ $review->comment }}</p>
            @else
                <p class="mb-0 small text-muted fst-italic">{{ __('reviews.tutor.no_comment') }}</p>
            @endif
        @else
            <p class="small text-muted mb-0">{{ __('reviews.booking_no_review') }}</p>
        @endif
    </section>
@endif
