{{-- Form booking di profil tutor (khusus murid). Variabel: $tutor, $slotDays, $selectedSubject --}}
@php
    $subjectOptions = $tutor->subjects->pluck('name', 'id')->all();
    $modes = $tutor->teaching_mode === \App\Enums\TeachingMode::Both ? ['online', 'offline'] : [$tutor->teaching_mode->value];
    $selectedMode = old('mode', $modes[0]);
    $picked = collect(old('schedules', []))->map(fn ($id) => (int) $id)->all();
    $max = \App\Models\Booking::MAX_SESSIONS;
    $isEn = app()->getLocale() === 'en';
@endphp

<form method="POST" action="{{ route('student.bookings.store') }}" novalidate
      data-booking-form data-price="{{ $tutor->price_per_session }}" data-max="{{ $max }}"
      data-thousands="{{ $isEn ? ',' : '.' }}"
      data-submit-label="{{ __('browse.booking.submit') }}"
      data-submit-count="{{ __('browse.booking.submit_count', ['count' => '__COUNT__']) }}">
    @csrf
    <input type="hidden" name="tutor_profile_id" value="{{ $tutor->id }}">

    {{-- Error untuk field tersembunyi (tutor tidak tersedia / mode tidak didukung) --}}
    @php
        $hiddenError = $errors->first('tutor_profile_id') ?: (count($modes) === 1 ? $errors->first('mode') : null);
    @endphp
    @if ($hiddenError)
        <div class="callout callout-danger small mb-3" role="alert">
            <i class="bi bi-exclamation-octagon callout-icon" aria-hidden="true"></i>
            <div>{{ $hiddenError }}</div>
        </div>
    @endif

    <x-form.select name="subject_id" :label="__('browse.booking.subject')" :options="$subjectOptions"
                   :value="$selectedSubject?->id ?? array_key_first($subjectOptions)" />

    {{-- Mode belajar --}}
    @if (count($modes) > 1)
        <fieldset class="mb-3">
            <legend class="form-label fs-6">{{ __('browse.booking.mode') }}</legend>
            <div class="d-flex gap-2">
                @foreach ($modes as $mode)
                    <input type="radio" class="btn-check" name="mode" id="book-mode-{{ $mode }}" value="{{ $mode }}"
                           autocomplete="off" @checked($selectedMode === $mode)>
                    <label class="btn btn-outline-primary flex-fill" for="book-mode-{{ $mode }}">
                        <i class="bi bi-{{ \App\Enums\TeachingMode::from($mode)->icon() }} me-1" aria-hidden="true"></i>
                        {{ __('enums.teaching_mode.'.$mode) }}
                    </label>
                @endforeach
            </div>
            @error('mode')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </fieldset>
    @else
        <input type="hidden" name="mode" value="{{ $modes[0] }}">
        <p class="small mb-3">
            <span class="fw-semibold">{{ __('browse.booking.mode') }}:</span>
            <i class="bi bi-{{ $tutor->teaching_mode->icon() }} ms-1 me-1 text-primary" aria-hidden="true"></i>{{ $tutor->teaching_mode->label() }}
        </p>
    @endif

    @if ($tutor->location)
        <p class="small text-muted mt-n2 mb-3" data-show-when="mode" data-show-values="offline">
            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ __('browse.booking.location_note', ['location' => $tutor->location]) }}
        </p>
    @endif

    {{-- Pilih slot --}}
    <fieldset class="mb-3" aria-describedby="slots-hint">
        <legend class="form-label fs-6 mb-1">{{ __('browse.booking.slots') }}</legend>
        <div class="form-text mt-0 mb-2" id="slots-hint">{{ __('browse.booking.slots_hint', ['duration' => duration_label($tutor->session_duration)]) }}</div>

        <div class="slot-picker @if ($errors->has('schedules') || $errors->has('schedules.*')) is-invalid @endif">
            @foreach ($slotDays as $daySlots)
                <div class="slot-picker-day">
                    <div class="slot-picker-date">{{ $daySlots->first()->date->translatedFormat('l, d M') }}</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($daySlots as $slot)
                            <input type="checkbox" class="btn-check" name="schedules[]" id="slot-{{ $slot->id }}" value="{{ $slot->id }}"
                                   autocomplete="off" @checked(in_array($slot->id, $picked, true))>
                            <label class="slot-chip slot-chip-option" for="slot-{{ $slot->id }}">{{ $slot->timeRange() }}</label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @if ($errors->has('schedules') || $errors->has('schedules.*'))
            <div class="text-danger small mt-2" role="alert">{{ $errors->first('schedules') ?: $errors->first('schedules.*') }}</div>
        @endif
    </fieldset>

    <x-form.textarea name="notes" :label="__('browse.booking.notes')" rows="2" maxlength="500" optional
                     :placeholder="__('browse.booking.notes_placeholder')" />

    {{-- Ringkasan harga (diperbarui otomatis oleh JavaScript) --}}
    <div class="booking-summary" aria-live="polite">
        <div class="d-flex justify-content-between">
            <span class="text-muted">{{ __('browse.booking.sessions') }}</span>
            <span><span data-booking-count>{{ count($picked) }}</span> × {{ rupiah($tutor->price_per_session) }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-baseline mt-1">
            <span class="fw-semibold">{{ __('browse.booking.total') }}</span>
            <span class="booking-total" data-booking-total>{{ rupiah($tutor->price_per_session * count($picked)) }}</span>
        </div>
    </div>

    <div class="d-grid mt-3">
        <button type="submit" class="btn btn-primary btn-lg" data-booking-submit @disabled(count($picked) === 0)>
            {{ count($picked) ? __('browse.booking.submit_count', ['count' => count($picked)]) : __('browse.booking.submit') }}
        </button>
    </div>
    <p class="small text-muted text-center mt-2 mb-0">
        <i class="bi bi-clock-history me-1" aria-hidden="true"></i>{{ __('browse.booking.pay_note') }}
    </p>
</form>
