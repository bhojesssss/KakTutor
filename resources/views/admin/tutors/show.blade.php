@extends('layouts.dashboard')

@php
    use App\Enums\TutorStatus;

    $user = $tutor->user;
    $isApproved = $tutor->status === TutorStatus::Approved;
    $rating = $tutor->reviews_avg_rating ? number_format($tutor->reviews_avg_rating, 1) : null;
@endphp

@section('title', __('tutors.show.title').' · '.$user->name)
@section('page-title', __('tutors.show.title'))
@section('page-subtitle', $user->name)

@section('page-actions')
    <a href="{{ route('admin.tutors.index', ['status' => $tutor->status->value]) }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('app.actions.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="row g-4">
        <div class="col-xl-8">
            {{-- Profil --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-profile">
                <h2 class="h6 section-label" id="sec-profile">{{ __('tutors.show.sections.profile') }}</h2>
                <div class="d-flex gap-3 align-items-start mb-3">
                    <x-avatar :user="$user" :size="64" />
                    <div class="min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="h5 mb-0">{{ $user->name }}</span>
                            <span class="badge {{ $tutor->status->badgeClass() }}">{{ $tutor->status->label() }}</span>
                        </div>
                        <div class="text-muted">{{ $tutor->education }}</div>
                        <p class="fw-semibold mt-2 mb-0">“{{ $tutor->headline }}”</p>
                    </div>
                </div>
                <p class="bio-text mb-0">{{ $tutor->bio }}</p>
            </section>

            {{-- Detail mengajar --}}
            <section class="card-kt p-4" aria-labelledby="sec-teaching">
                <h2 class="h6 section-label" id="sec-teaching">{{ __('tutors.show.sections.teaching') }}</h2>
                <dl class="detail-list">
                    <dt>{{ __('tutors.fields.subjects') }}</dt>
                    <dd class="d-flex flex-wrap gap-1">
                        @forelse ($tutor->subjects as $subject)
                            <span class="badge badge-soft"><i class="bi bi-{{ $subject->icon }} me-1" aria-hidden="true"></i>{{ $subject->name }}</span>
                        @empty
                            —
                        @endforelse
                    </dd>
                    <dt>{{ __('tutors.fields.price') }}</dt>
                    <dd>{{ rupiah($tutor->price_per_session) }}</dd>
                    <dt>{{ __('tutors.fields.duration') }}</dt>
                    <dd>{{ duration_label($tutor->session_duration) }}</dd>
                    <dt>{{ __('tutors.fields.mode') }}</dt>
                    <dd><i class="bi bi-{{ $tutor->teaching_mode->icon() }} me-1 text-primary" aria-hidden="true"></i>{{ $tutor->teaching_mode->label() }}</dd>
                    @if ($tutor->location)
                        <dt>{{ __('tutors.fields.location') }}</dt>
                        <dd>{{ $tutor->location }}</dd>
                    @endif
                </dl>
            </section>
        </div>

        <div class="col-xl-4">
            {{-- Keputusan --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-decision">
                <h2 class="h6 section-label" id="sec-decision">{{ __('tutors.show.sections.decision') }}</h2>
                <p class="text-muted small">{{ __('tutors.show.'.$tutor->status->value.'_hint') }}</p>

                @if ($tutor->status === TutorStatus::Rejected && $tutor->rejection_reason)
                    <div class="callout callout-danger mb-3 small">
                        <div>
                            <div class="fw-semibold">{{ __('tutors.show.rejection_reason') }}</div>
                            {{ $tutor->rejection_reason }}
                        </div>
                    </div>
                @endif

                <div class="d-grid gap-2">
                    @unless ($isApproved)
                        <form method="POST" action="{{ route('admin.tutors.approve', $tutor) }}" class="d-grid">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i> {{ __('tutors.approve') }}
                            </button>
                        </form>
                    @endunless
                    @if ($tutor->status !== TutorStatus::Rejected)
                        <button type="button" class="btn btn-light text-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-{{ $isApproved ? 'slash-circle' : 'x-circle' }} me-1" aria-hidden="true"></i>
                            {{ $isApproved ? __('tutors.revoke') : __('tutors.reject') }}
                        </button>
                    @endif
                </div>
            </section>

            {{-- Kontak --}}
            <section class="card-kt p-4 mb-4" aria-labelledby="sec-contact">
                <h2 class="h6 section-label" id="sec-contact">{{ __('tutors.show.sections.contact') }}</h2>
                <dl class="detail-list detail-list-stacked">
                    <dt>{{ __('users.fields.email') }}</dt>
                    <dd class="text-break"><a href="mailto:{{ $user->email }}" class="link-primary">{{ $user->email }}</a></dd>
                    <dt>{{ __('tutors.fields.phone') }}</dt>
                    <dd>{{ $user->phone ?: '—' }}</dd>
                    <dt>{{ __('tutors.fields.joined') }}</dt>
                    <dd>{{ $user->created_at->translatedFormat('d M Y') }}</dd>
                    <dt>{{ __('tutors.show.submitted') }}</dt>
                    <dd>{{ $tutor->updated_at->translatedFormat('d M Y, H:i') }}</dd>
                    @if ($tutor->approved_at)
                        <dt>{{ __('tutors.show.approved_at') }}</dt>
                        <dd>{{ $tutor->approved_at->translatedFormat('d M Y') }}</dd>
                    @endif
                </dl>
            </section>

            {{-- Aktivitas --}}
            <section class="card-kt p-4" aria-labelledby="sec-activity">
                <h2 class="h6 section-label" id="sec-activity">{{ __('tutors.show.sections.activity') }}</h2>
                <dl class="detail-list">
                    <dt>{{ __('tutors.show.rating') }}</dt>
                    <dd>
                        @if ($rating)
                            <i class="bi bi-star-fill rating-star" aria-hidden="true"></i> {{ $rating }}
                            <span class="text-muted fw-normal small">({{ trans_choice('tutors.show.reviews', $tutor->reviews_count, ['count' => $tutor->reviews_count]) }})</span>
                        @else
                            <span class="text-muted fw-normal">{{ __('tutors.show.no_rating') }}</span>
                        @endif
                    </dd>
                    <dt>{{ __('tutors.show.upcoming_slots') }}</dt>
                    <dd>{{ $tutor->upcoming_slots_count }}</dd>
                    <dt>{{ __('tutors.show.completed_sessions') }}</dt>
                    <dd>{{ $tutor->completed_bookings_count }}</dd>
                </dl>
            </section>
        </div>
    </div>

    {{-- Modal tolak / cabut verifikasi --}}
    @if ($tutor->status !== TutorStatus::Rejected)
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalTitle" aria-hidden="true"
             @if ($errors->has('reason')) data-show-on-load @endif>
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('admin.tutors.reject', $tutor) }}" class="modal-content modal-kt" novalidate>
                    @csrf
                    @method('PATCH')
                    <div class="modal-body p-4">
                        <span class="danger-icon mb-3" aria-hidden="true"><i class="bi bi-person-x"></i></span>
                        <h2 class="h5" id="rejectModalTitle">
                            {{ $isApproved ? __('tutors.reject_modal.revoke_title') : __('tutors.reject_modal.title') }}
                        </h2>
                        <p class="text-muted">{{ $isApproved ? __('tutors.reject_modal.revoke_text') : __('tutors.reject_modal.text') }}</p>
                        <x-form.textarea name="reason" :label="__('tutors.reject_modal.reason')" rows="4" maxlength="500"
                                         :placeholder="__('tutors.reject_modal.reason_placeholder')"
                                         :hint="__('tutors.reject_modal.reason_hint')" />
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                        <button type="submit" class="btn btn-danger">
                            {{ $isApproved ? __('tutors.reject_modal.revoke_submit') : __('tutors.reject_modal.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
