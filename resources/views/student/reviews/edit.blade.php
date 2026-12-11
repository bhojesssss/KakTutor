@extends('layouts.dashboard')

@php
    $booking = $review->booking;
@endphp

@section('title', __('reviews.form.edit_title'))
@section('page-title', __('reviews.form.edit_title'))
@section('page-subtitle', __('reviews.for_booking', ['subject' => $booking->subject->name, 'name' => $review->tutorProfile->user->name]))

@section('page-actions')
    <a href="{{ route('student.bookings.show', $booking) }}#review" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('reviews.booking_link') }}
    </a>
@endsection

@section('dashboard')
    <div class="row">
        <div class="col-lg-8 col-xl-7">
            <section class="card-kt p-4" aria-labelledby="sec-edit">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <x-avatar :user="$review->tutorProfile->user" :size="48" />
                    <div class="min-w-0">
                        <h2 class="h6 mb-0" id="sec-edit">{{ $review->tutorProfile->user->name }}</h2>
                        <div class="small text-muted">
                            {{ $booking->code }} · {{ trans_choice('bookings.sessions', $booking->session_count, ['count' => $booking->session_count]) }}
                            @if ($booking->completed_at)
                                · {{ __('reviews.pending.finished_on', ['date' => $booking->completed_at->translatedFormat('d M Y')]) }}
                            @endif
                        </div>
                    </div>
                </div>
                @include('reviews._form', ['action' => route('student.reviews.update', $review), 'review' => $review])
            </section>
        </div>
    </div>
@endsection
