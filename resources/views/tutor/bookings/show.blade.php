@extends('layouts.dashboard')

@php
    use App\Enums\BookingStatus;

    $status = $booking->status;
    $student = $booking->student;
    $isOnline = $booking->mode->value === 'online';
    $calloutClass = match ($status) {
        BookingStatus::PendingPayment => 'callout-warning',
        BookingStatus::WaitingVerification => 'callout-info',
        BookingStatus::Confirmed, BookingStatus::Completed => 'callout-success',
        BookingStatus::Cancelled => 'callout-danger',
    };
    $lastEnd = $booking->lastSessionEndsAt();
@endphp

@section('title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-subtitle', __('bookings.show.created', ['date' => $booking->created_at->translatedFormat('d M Y, H:i')]))

@section('page-actions')
    <a href="{{ route('tutor.bookings.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('bookings.tutor.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="callout {{ $calloutClass }} mb-4" role="status">
        <i class="bi bi-{{ $status->icon() }} callout-icon" aria-hidden="true"></i>
        <div>
            <div class="fw-bold">{{ $status->label() }}</div>
            <div>{{ __('bookings.tutor.status_hint.'.$status->value, ['due' => $booking->payment_due_at?->translatedFormat('l, d M H:i')]) }}</div>
            @if ($status === BookingStatus::Cancelled)
                @include('bookings._cancel-info')
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7 col-xl-8">
            @include('bookings._sessions')

            <section class="card-kt p-4" aria-labelledby="sec-detail">
                <h2 class="h6 section-label" id="sec-detail">{{ __('bookings.show.detail') }}</h2>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <x-avatar :user="$student" :size="48" />
                    <div class="min-w-0">
                        <div class="small text-muted">{{ __('bookings.show.student') }}</div>
                        <div class="fw-bold">{{ $student->name }}</div>
                    </div>
                </div>

                <dl class="detail-list mb-0">
                    <dt>{{ __('bookings.show.subject') }}</dt>
                    <dd>{{ $booking->subject->name }}</dd>
                    <dt>{{ __('bookings.show.mode') }}</dt>
                    <dd><i class="bi bi-{{ $booking->mode->icon() }} me-1 text-primary" aria-hidden="true"></i>{{ $booking->mode->label() }}</dd>
                    @if ($booking->isStatus(BookingStatus::Confirmed, BookingStatus::Completed))
                        <dt>{{ __('bookings.show.contact') }}</dt>
                        <dd>
                            <a href="mailto:{{ $student->email }}" class="d-block text-break">{{ $student->email }}</a>
                            @if ($student->phone)
                                <span class="text-muted">{{ $student->phone }}</span>
                            @endif
                        </dd>
                    @endif
                    @if ($booking->notes)
                        <dt>{{ __('bookings.show.notes') }}</dt>
                        <dd class="bio-text">{{ $booking->notes }}</dd>
                    @endif
                    <dt>{{ __('bookings.show.total') }}</dt>
                    <dd class="fw-bold">{{ rupiah($booking->total_price) }}</dd>
                </dl>
            </section>

            @include('reviews._booking-review')
        </div>

        <div class="col-lg-5 col-xl-4">
            {{-- Info sesi (link meeting / lokasi) --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-meeting">
                <h2 class="h6 section-label" id="sec-meeting">{{ __('bookings.tutor.meeting') }}</h2>

                @if ($status === BookingStatus::Confirmed)
                    <form method="POST" action="{{ route('tutor.bookings.meeting', $booking) }}" novalidate>
                        @csrf
                        @method('PATCH')
                        @if ($isOnline)
                            <x-form.input name="meeting_link" type="url" :label="__('bookings.show.meeting_link')" :value="$booking->meeting_link"
                                          placeholder="https://meet.google.com/abc-defg-hij" maxlength="255"
                                          :hint="__('bookings.tutor.meeting_hint_online')" />
                        @else
                            <x-form.input name="meeting_location" :label="__('bookings.show.location')" :value="$booking->meeting_location"
                                          maxlength="120" :hint="__('bookings.tutor.meeting_hint_offline')" />
                        @endif
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">{{ __('bookings.tutor.save_meeting') }}</button>
                        </div>
                    </form>
                @elseif ($booking->meeting_link || $booking->meeting_location)
                    <p class="mb-0 text-break">{{ $booking->meeting_link ?? $booking->meeting_location }}</p>
                @else
                    <p class="small text-muted mb-0">{{ __('bookings.tutor.meeting_locked') }}</p>
                @endif
            </section>

            {{-- Tandai selesai --}}
            @if ($status === BookingStatus::Confirmed)
                <section class="card-kt p-4" aria-labelledby="sec-complete">
                    <h2 class="h6 section-label" id="sec-complete">{{ __('bookings.tutor.complete') }}</h2>
                    @if ($booking->canBeCompleted())
                        <p class="small text-muted">{{ __('bookings.tutor.complete_text') }}</p>
                        <button type="button" class="btn btn-accent w-100" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="bi bi-check2-all me-1" aria-hidden="true"></i>{{ __('bookings.tutor.complete') }}
                        </button>
                    @else
                        <p class="small text-muted mb-0">{{ __('bookings.tutor.complete_locked', ['date' => $lastEnd?->translatedFormat('l, d M Y H:i')]) }}</p>
                    @endif
                </section>
            @endif
        </div>
    </div>

    @if ($booking->canBeCompleted())
        <div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('tutor.bookings.complete', $booking) }}" class="modal-content modal-kt">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body p-4">
                        <span class="feature-icon tone-green mb-3" aria-hidden="true"><i class="bi bi-check2-all"></i></span>
                        <h2 class="h5" id="completeModalTitle">{{ __('bookings.tutor.complete_title') }}</h2>
                        <p class="text-muted mb-0">{{ __('bookings.tutor.complete_text') }}</p>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('bookings.tutor.complete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
