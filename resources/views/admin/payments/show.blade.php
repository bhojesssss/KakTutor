@extends('layouts.dashboard')

@php
    use App\Enums\BookingStatus;
    use App\Enums\PaymentStatus;

    $isPending = $payment->status === PaymentStatus::Pending;
    $actionable = $isPending && $booking->isStatus(BookingStatus::WaitingVerification);
    $matches = $payment->matchesBill();
    $first = $booking->schedules->first();
@endphp

@section('title', __('payments.show.title', ['code' => $booking->code]))
@section('page-title', __('payments.show.title', ['code' => $booking->code]))
@section('page-subtitle', __('payments.submitted.sent_at', ['date' => $payment->created_at->translatedFormat('d M Y, H:i')]))

@section('page-actions')
    <a href="{{ route('admin.payments.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('payments.show.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="row g-4">
        {{-- Bukti bayar --}}
        <div class="col-lg-6 col-xl-5">
            <section class="card-kt p-4 h-100" aria-labelledby="sec-proof">
                <div class="d-flex justify-content-between align-items-baseline gap-2 mb-3">
                    <h2 class="h6 section-label mb-0" id="sec-proof">{{ __('payments.show.proof') }}</h2>
                    <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener" class="small fw-semibold link-primary">
                        {{ __('payments.show.open_proof') }} <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
                @if ($payment->isPdf())
                    <div class="empty-state py-4">
                        <span class="empty-icon tone-red"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i></span>
                        <p class="small text-muted mb-0">{{ __('payments.show.pdf_proof') }}</p>
                    </div>
                @else
                    <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener" class="proof-frame">
                        <img src="{{ route('payments.proof', $payment) }}" alt="{{ __('payments.show.proof') }} {{ $booking->code }}" loading="lazy">
                    </a>
                @endif
            </section>
        </div>

        <div class="col-lg-6 col-xl-7">
            {{-- Keputusan --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-decision">
                <h2 class="h6 section-label" id="sec-decision">{{ __('payments.show.decision') }}</h2>

                @if ($actionable)
                    <p class="small text-muted">{{ __('payments.show.decision_hint') }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('payments.approve') }}
                            </button>
                        </form>
                        <button type="button" class="btn btn-light text-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i>{{ __('payments.reject') }}
                        </button>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->label() }}</span>
                        @if ($payment->verified_at)
                            <span class="small text-muted">{{ __('payments.show.verified_by', ['name' => $payment->verifier?->name ?? '—', 'date' => $payment->verified_at->translatedFormat('d M Y, H:i')]) }}</span>
                        @endif
                    </div>
                    @if ($payment->admin_note)
                        <p class="small mb-0"><span class="fw-semibold">{{ __('payments.show.admin_note') }}:</span> {{ $payment->admin_note }}</p>
                    @endif
                    @if ($isPending)
                        <p class="small text-danger mb-0 mt-2">{{ __('payments.show.not_actionable', ['status' => strtolower($booking->status->label())]) }}</p>
                    @endif
                @endif
            </section>

            {{-- Data pembayaran --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-payment">
                <h2 class="h6 section-label" id="sec-payment">{{ __('payments.show.payment') }}</h2>
                <dl class="detail-list mb-0">
                    <dt>{{ __('payments.table.amount') }}</dt>
                    <dd>
                        <span class="fw-bold">{{ rupiah($payment->amount) }}</span>
                        @if ($matches)
                            <span class="badge badge-soft-success ms-1 text-wrap text-start lh-sm"><i class="bi bi-check2 me-1" aria-hidden="true"></i>{{ __('payments.show.amount_match') }}</span>
                        @else
                            <span class="badge badge-soft-danger ms-1 text-wrap text-start lh-sm"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>{{ __('payments.show.amount_mismatch', ['total' => rupiah($booking->total_price)]) }}</span>
                        @endif
                    </dd>
                    <dt>{{ __('payments.table.method') }}</dt>
                    <dd>{{ $payment->method->label() }}</dd>
                    <dt>{{ __('payments.upload.sender_name') }}</dt>
                    <dd>{{ $payment->sender_name }}</dd>
                </dl>
            </section>

            {{-- Data booking --}}
            <section class="card-kt p-4" aria-labelledby="sec-booking">
                <div class="d-flex justify-content-between align-items-baseline gap-2">
                    <h2 class="h6 section-label" id="sec-booking">{{ __('payments.show.booking') }}</h2>
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="small fw-semibold link-primary">{{ $booking->code }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <dl class="detail-list mb-0">
                    <dt>{{ __('payments.show.student') }}</dt>
                    <dd>{{ $booking->student->name }} <span class="text-muted small">· {{ $booking->student->email }}</span></dd>
                    <dt>{{ __('payments.show.tutor') }}</dt>
                    <dd>{{ $booking->tutorProfile->user->name }}</dd>
                    <dt>{{ __('bookings.show.subject') }}</dt>
                    <dd>{{ $booking->subject->name }}</dd>
                    <dt>{{ __('payments.show.sessions') }}</dt>
                    <dd>{{ $booking->session_count }} × {{ rupiah($booking->price_per_session) }}</dd>
                    <dt>{{ __('payments.show.bill') }}</dt>
                    <dd class="fw-bold">{{ rupiah($booking->total_price) }}</dd>
                    @if ($first)
                        <dt>{{ __('payments.show.first_session') }}</dt>
                        <dd>{{ $first->date->translatedFormat('l, d M Y') }} · {{ $first->timeRange() }}</dd>
                    @endif
                    <dt>{{ __('app.labels.status') }}</dt>
                    <dd><span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span></dd>
                </dl>

                @if ($booking->payments->count() > 1)
                    <h3 class="h6 section-label mt-4">{{ __('payments.show.history') }}</h3>
                    @foreach ($booking->payments as $item)
                        @include('bookings._payment-item', [
                            'payment' => $item,
                            'showProof' => $item->id !== $payment->id,
                            'link' => null,
                        ])
                    @endforeach
                @endif
            </section>
        </div>
    </div>

    @if ($actionable)
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalTitle" aria-hidden="true"
             @if ($errors->has('admin_note')) data-show-on-load @endif>
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="modal-content modal-kt" novalidate>
                    @csrf
                    @method('PATCH')
                    <div class="modal-body p-4">
                        <span class="danger-icon mb-3" aria-hidden="true"><i class="bi bi-receipt-cutoff"></i></span>
                        <h2 class="h5" id="rejectModalTitle">{{ __('payments.reject_modal.title') }}</h2>
                        <p class="text-muted">{{ __('payments.reject_modal.text') }}</p>
                        <x-form.textarea name="admin_note" :label="__('payments.reject_modal.note')" rows="3" maxlength="255"
                                         :placeholder="__('payments.reject_modal.note_placeholder')" />
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('payments.reject_modal.confirm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
