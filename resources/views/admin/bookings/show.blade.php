@extends('layouts.dashboard')

@php
    use App\Enums\BookingStatus;

    $isActive = $booking->isStatus(...BookingStatus::active());
@endphp

@section('title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-subtitle', __('bookings.show.created', ['date' => $booking->created_at->translatedFormat('d M Y, H:i')]))

@section('page-actions')
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('bookings.admin.back') }}
    </a>
    @if ($isActive)
        <button type="button" class="btn btn-light text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
            <i class="bi bi-x-circle me-1" aria-hidden="true"></i>{{ __('bookings.cancel.button') }}
        </button>
    @endif
@endsection

@section('dashboard')
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <span class="badge {{ $booking->status->badgeClass() }} fs-6 fw-semibold">
            <i class="bi bi-{{ $booking->status->icon() }} me-1" aria-hidden="true"></i>{{ $booking->status->label() }}
        </span>
        @if ($booking->isStatus(BookingStatus::PendingPayment) && $booking->payment_due_at)
            <span class="small text-due fw-semibold">{{ __('bookings.pay_before', ['date' => $booking->payment_due_at->translatedFormat('D, d M H:i')]) }}</span>
        @endif
    </div>

    @if ($booking->isStatus(BookingStatus::Cancelled))
        <div class="callout callout-danger mb-4">
            <i class="bi bi-x-circle callout-icon" aria-hidden="true"></i>
            <div>
                <div class="fw-bold">{{ __('bookings.show.cancel_info') }}</div>
                @include('bookings._cancel-info')
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            @include('bookings._sessions')

            <section class="card-kt p-4" aria-labelledby="sec-detail">
                <h2 class="h6 section-label" id="sec-detail">{{ __('bookings.show.detail') }}</h2>
                <dl class="detail-list mb-0">
                    <dt>{{ __('bookings.show.student') }}</dt>
                    <dd>{{ $booking->student->name }} <span class="small text-muted d-block">{{ $booking->student->email }}</span></dd>
                    <dt>{{ __('bookings.show.tutor') }}</dt>
                    <dd>
                        <a href="{{ route('admin.tutors.show', $booking->tutorProfile) }}">{{ $booking->tutorProfile->user->name }}</a>
                        <span class="small text-muted d-block">{{ $booking->tutorProfile->user->email }}</span>
                    </dd>
                    <dt>{{ __('bookings.show.subject') }}</dt>
                    <dd>{{ $booking->subject->name }}</dd>
                    <dt>{{ __('bookings.show.mode') }}</dt>
                    <dd>{{ $booking->mode->label() }}</dd>
                    @if ($booking->meeting_link)
                        <dt>{{ __('bookings.show.meeting_link') }}</dt>
                        <dd class="text-break">{{ $booking->meeting_link }}</dd>
                    @endif
                    @if ($booking->meeting_location)
                        <dt>{{ __('bookings.show.location') }}</dt>
                        <dd>{{ $booking->meeting_location }}</dd>
                    @endif
                    @if ($booking->notes)
                        <dt>{{ __('bookings.show.notes') }}</dt>
                        <dd class="bio-text">{{ $booking->notes }}</dd>
                    @endif
                </dl>
            </section>

            @include('reviews._booking-review')
        </div>

        <div class="col-lg-5">
            <section class="card-kt p-4" aria-labelledby="sec-payment">
                <h2 class="h6 section-label" id="sec-payment">{{ __('bookings.show.payment') }}</h2>
                <div class="booking-summary mb-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">{{ __('bookings.show.price') }}</span>
                        <span>{{ $booking->session_count }} × {{ rupiah($booking->price_per_session) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline mt-1">
                        <span class="fw-semibold">{{ __('bookings.show.total') }}</span>
                        <span class="booking-total">{{ rupiah($booking->total_price) }}</span>
                    </div>
                </div>

                @forelse ($booking->payments as $payment)
                    @include('bookings._payment-item', [
                        'payment' => $payment,
                        'showProof' => false,
                        'link' => route('admin.payments.show', $payment),
                    ])
                @empty
                    <p class="small text-muted mb-0">{{ __('bookings.admin.no_payment') }}</p>
                @endforelse
            </section>
        </div>
    </div>

    @if ($isActive)
        @include('bookings._cancel-modal', [
            'action' => route('admin.bookings.cancel', $booking),
            'text' => __('bookings.cancel.admin_text'),
        ])
    @endif
@endsection
