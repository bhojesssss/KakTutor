@extends('layouts.dashboard')

@php
    use App\Enums\BookingStatus;
    use App\Enums\PaymentMethod;
    use App\Enums\PaymentStatus;

    $tutor = $booking->tutorProfile;
    $status = $booking->status;
    $calloutClass = match ($status) {
        BookingStatus::PendingPayment => 'callout-warning',
        BookingStatus::WaitingVerification => 'callout-info',
        BookingStatus::Confirmed, BookingStatus::Completed => 'callout-success',
        BookingStatus::Cancelled => 'callout-danger',
    };
    $due = $booking->payment_due_at?->translatedFormat('l, d M Y H:i');
    $payment = $booking->latestPayment;
    $showContact = $booking->isStatus(BookingStatus::Confirmed, BookingStatus::Completed);
@endphp

@section('title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-title', __('bookings.show.title', ['code' => $booking->code]))
@section('page-subtitle', __('bookings.show.created', ['date' => $booking->created_at->translatedFormat('d M Y, H:i')]))

@section('page-actions')
    <a href="{{ route('student.bookings.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('bookings.show.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="callout {{ $calloutClass }} mb-4" role="status">
        <i class="bi bi-{{ $status->icon() }} callout-icon" aria-hidden="true"></i>
        <div>
            <div class="fw-bold">{{ $status->label() }}</div>
            <div>{{ __('bookings.status_hint.'.($booking->isExpired() ? 'expired' : $status->value), ['due' => $due]) }}</div>
            @if ($status === BookingStatus::Cancelled)
                @include('bookings._cancel-info')
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7 col-xl-8">
            {{-- Ulasan (setelah booking selesai) --}}
            @if ($status === BookingStatus::Completed)
                <section class="card-kt p-4 mb-4 review-panel" id="review" aria-labelledby="sec-review">
                    @if ($booking->review)
                        @php
                            $review = $booking->review;
                        @endphp
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h6 section-label mb-0" id="sec-review">{{ __('reviews.yours') }}</h2>
                            <div class="d-flex gap-2">
                                <a href="{{ route('student.reviews.edit', $review) }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-pencil me-1" aria-hidden="true"></i>{{ __('reviews.edit') }}
                                </a>
                                <button type="button" class="btn btn-light btn-sm text-danger" data-bs-toggle="modal" data-bs-target="#deleteReview-{{ $review->id }}">
                                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>{{ __('reviews.delete') }}
                                </button>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <x-stars :rating="$review->rating" class="rating-star" />
                            <span class="fw-semibold">{{ __('reviews.rating_labels.'.$review->rating) }}</span>
                            <span class="small text-muted">· {{ $review->created_at->translatedFormat('d M Y') }}@if ($review->updated_at->gt($review->created_at->copy()->addMinute())) ({{ __('reviews.edited') }})@endif</span>
                        </div>
                        @if ($review->comment)
                            <p class="mb-0 bio-text">{{ $review->comment }}</p>
                        @endif
                    @else
                        <h2 class="h6 section-label" id="sec-review">{{ __('reviews.form.title') }}</h2>
                        <p class="mb-3">{{ __('reviews.form.text', ['subject' => $booking->subject->name, 'name' => $tutor->user->name]) }}</p>
                        @include('reviews._form', ['action' => route('student.reviews.store', $booking), 'review' => null])
                    @endif
                </section>
            @endif

            @include('bookings._sessions')

            {{-- Rincian --}}
            <section class="card-kt p-4" aria-labelledby="sec-detail">
                <h2 class="h6 section-label" id="sec-detail">{{ __('bookings.show.detail') }}</h2>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <x-avatar :user="$tutor->user" :size="48" />
                    <div class="min-w-0 flex-grow-1">
                        <div class="small text-muted">{{ __('bookings.show.tutor') }}</div>
                        <div class="fw-bold">{{ $tutor->user->name }}</div>
                    </div>
                    <a href="{{ route('tutors.show', $tutor) }}" class="btn btn-light btn-sm">{{ __('bookings.show.tutor_profile') }}</a>
                </div>

                <dl class="detail-list mb-0">
                    <dt>{{ __('bookings.show.subject') }}</dt>
                    <dd>{{ $booking->subject->name }}</dd>
                    <dt>{{ __('bookings.show.mode') }}</dt>
                    <dd><i class="bi bi-{{ $booking->mode->icon() }} me-1 text-primary" aria-hidden="true"></i>{{ $booking->mode->label() }}</dd>

                    @if ($booking->mode->value === 'offline' && $booking->meeting_location)
                        <dt>{{ __('bookings.show.location') }}</dt>
                        <dd>{{ $booking->meeting_location }}</dd>
                    @endif

                    @if ($booking->mode->value === 'online' && $status === BookingStatus::Confirmed)
                        <dt>{{ __('bookings.show.meeting_link') }}</dt>
                        <dd>
                            @if ($booking->meeting_link)
                                <a href="{{ $booking->meeting_link }}" target="_blank" rel="noopener noreferrer" class="text-break fw-semibold">
                                    {{ $booking->meeting_link }} <i class="bi bi-box-arrow-up-right small" aria-hidden="true"></i>
                                </a>
                            @else
                                <span class="text-muted">{{ __('bookings.show.meeting_pending') }}</span>
                            @endif
                        </dd>
                    @endif

                    @if ($showContact)
                        <dt>{{ __('bookings.show.contact') }}</dt>
                        <dd>
                            <a href="mailto:{{ $tutor->user->email }}" class="d-block text-break">{{ $tutor->user->email }}</a>
                            @if ($tutor->user->phone)
                                <span class="text-muted">{{ $tutor->user->phone }}</span>
                            @endif
                        </dd>
                    @endif

                    @if ($booking->notes)
                        <dt>{{ __('bookings.show.notes') }}</dt>
                        <dd class="bio-text">{{ $booking->notes }}</dd>
                    @endif
                </dl>
            </section>
        </div>

        {{-- Pembayaran --}}
        <div class="col-lg-5 col-xl-4">
            <section class="card-kt p-4 booking-panel" aria-labelledby="sec-payment">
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

                @if ($status === BookingStatus::PendingPayment)
                    <p class="small mb-1 text-muted">{{ __('bookings.show.due') }}</p>
                    <p class="fw-bold text-due mb-3"><i class="bi bi-alarm me-1" aria-hidden="true"></i>{{ $due }}</p>

                    @if ($payment?->status === PaymentStatus::Rejected)
                        <div class="callout callout-danger small mb-3">
                            <i class="bi bi-arrow-repeat callout-icon" aria-hidden="true"></i>
                            <div>
                                <div class="fw-bold">{{ __('payments.upload.resubmit_title') }}</div>
                                <div>{{ __('payments.upload.resubmit_text') }} {{ $payment->admin_note }}</div>
                            </div>
                        </div>
                    @endif

                    <p class="small mb-2">{{ __('bookings.show.pay_to') }}</p>
                    <ul class="list-unstyled d-grid gap-2 mb-4">
                        @foreach ($accounts as $account)
                            @php
                                $method = PaymentMethod::from($account['method']);
                            @endphp
                            <li class="pay-account">
                                <i class="bi bi-{{ $method->icon() }} pay-account-icon {{ tone($method->value) }}" aria-hidden="true"></i>
                                <div class="min-w-0">
                                    <div class="small text-muted">{{ $account['provider'] }}</div>
                                    <div class="fw-bold font-monospace">{{ $account['number'] }}</div>
                                    <div class="small">{{ __('bookings.show.account_holder', ['name' => $account['holder']]) }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Form upload bukti bayar --}}
                    <form method="POST" action="{{ route('student.bookings.payment', $booking) }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        <h3 class="h6 mb-3">{{ __('payments.upload.title') }}</h3>

                        <fieldset class="mb-3">
                            <legend class="form-label fs-6">{{ __('payments.upload.method') }}</legend>
                            <div class="d-flex gap-2">
                                @foreach (PaymentMethod::cases() as $method)
                                    <input type="radio" class="btn-check" name="method" id="method-{{ $method->value }}" value="{{ $method->value }}"
                                           autocomplete="off" @checked(old('method', 'bank_transfer') === $method->value)>
                                    <label class="btn btn-outline-primary btn-sm flex-fill text-nowrap px-2 @error('method') is-invalid @enderror" for="method-{{ $method->value }}">
                                        <i class="bi bi-{{ $method->icon() }} me-1" aria-hidden="true"></i>{{ $method->label() }}
                                    </label>
                                @endforeach
                            </div>
                            @error('method')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </fieldset>

                        <x-form.input name="sender_name" :label="__('payments.upload.sender_name')" :value="auth()->user()->name"
                                      :hint="__('payments.upload.sender_hint')" maxlength="100" autocomplete="name" />

                        <x-form.input name="amount" :label="__('payments.upload.amount')" prefix="Rp" inputmode="numeric"
                                      :value="$booking->total_price"
                                      :hint="__('payments.upload.amount_hint', ['total' => rupiah($booking->total_price)])" />

                        <x-form.input name="proof" type="file" :label="__('payments.upload.proof')" accept=".jpg,.jpeg,.png,.pdf"
                                      :hint="__('payments.upload.proof_hint')" />

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload me-1" aria-hidden="true"></i>{{ __('payments.upload.submit') }}
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">
                    <button type="button" class="btn btn-light text-danger w-100" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="bi bi-x-circle me-1" aria-hidden="true"></i>{{ __('bookings.cancel.button') }}
                    </button>
                @elseif ($payment)
                    @include('bookings._payment-item', ['payment' => $payment, 'showProof' => true])
                    @if ($status === BookingStatus::WaitingVerification)
                        <p class="small text-muted mt-3 mb-0">{{ __('bookings.cancel.student_only_pending') }}</p>
                    @endif
                @endif
            </section>
        </div>
    </div>

    @if ($booking->review)
        @include('reviews._delete-modal', ['review' => $booking->review])
    @endif

    @if ($status === BookingStatus::PendingPayment)
        @include('bookings._cancel-modal', [
            'action' => route('student.bookings.cancel', $booking),
            'text' => __('bookings.cancel.text'),
        ])
    @endif
@endsection
