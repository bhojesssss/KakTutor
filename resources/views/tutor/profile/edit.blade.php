@extends('layouts.dashboard')

@php
    $isNew = ! $profile->exists;
    $status = $profile->status;
    $statusKey = $isNew ? 'none' : $status->value;
    $callout = [
        'none' => ['info', 'info-circle'],
        'pending' => ['warning', 'hourglass-split'],
        'approved' => ['success', 'patch-check'],
        'rejected' => ['danger', 'exclamation-octagon'],
    ][$statusKey];
    $submitLabel = match (true) {
        $isNew => __('tutor_profile.submit'),
        $status === \App\Enums\TutorStatus::Rejected => __('tutor_profile.resubmit'),
        default => __('app.actions.save_changes'),
    };
    $selected = collect(old('subjects', $selectedSubjects))->map(fn ($id) => (int) $id)->all();
    $currentMode = old('teaching_mode', $profile->teaching_mode?->value);
    $durationOptions = collect(\App\Models\TutorProfile::DURATIONS)->mapWithKeys(fn ($m) => [$m => duration_label($m)])->all();
@endphp

@section('title', $isNew ? __('tutor_profile.title_create') : __('tutor_profile.title_edit'))
@section('page-title', $isNew ? __('tutor_profile.title_create') : __('tutor_profile.title_edit'))
@section('page-subtitle', __('tutor_profile.subtitle'))

@section('dashboard')
    {{-- Status verifikasi --}}
    <div class="callout callout-{{ $callout[0] }} mb-4" role="status">
        <i class="bi bi-{{ $callout[1] }} callout-icon" aria-hidden="true"></i>
        <div>
            <div class="fw-bold">{{ __('tutor_profile.status.'.$statusKey.'.title') }}</div>
            <p class="mb-0">{{ __('tutor_profile.status.'.$statusKey.'.text') }}</p>
            @if ($statusKey === 'rejected' && $profile->rejection_reason)
                <div class="callout-note mt-2">
                    <span class="fw-semibold">{{ __('tutor_profile.status.rejected.note') }}:</span>
                    {{ $profile->rejection_reason }}
                </div>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('tutor.profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-xl-8">
                {{-- Tentang kamu --}}
                <section class="card-kt p-4 mb-4" aria-labelledby="sec-about">
                    <h2 class="h6 section-label" id="sec-about">{{ __('tutor_profile.sections.about') }}</h2>

                    <x-form.input name="headline" :label="__('tutor_profile.fields.headline')" :value="$profile->headline"
                                  :hint="__('tutor_profile.fields.headline_hint')" maxlength="120" />

                    <x-form.input name="education" :label="__('tutor_profile.fields.education')" :value="$profile->education"
                                  :placeholder="__('tutor_profile.fields.education_placeholder')" maxlength="120" />

                    <x-form.textarea name="bio" :label="__('tutor_profile.fields.bio')" :value="$profile->bio"
                                     :hint="__('tutor_profile.fields.bio_hint')" rows="6" maxlength="2000"
                                     data-char-count="bio-count" />
                    <div class="char-count" id="bio-count" aria-live="polite"></div>
                </section>

                {{-- Mata kuliah --}}
                <section class="card-kt p-4 mb-4" aria-labelledby="sec-teaching">
                    <h2 class="h6 section-label" id="sec-teaching">{{ __('tutor_profile.sections.teaching') }}</h2>

                    <fieldset aria-describedby="subjects-hint">
                        <legend class="form-label fs-6">{{ __('tutor_profile.fields.subjects') }}</legend>
                        <div class="form-text mt-0 mb-2" id="subjects-hint">{{ __('tutor_profile.fields.subjects_hint') }}</div>
                        <div class="chip-grid">
                            @foreach ($subjects as $subject)
                                <input type="checkbox" class="btn-check" name="subjects[]" id="subject-{{ $subject->id }}"
                                       value="{{ $subject->id }}" autocomplete="off" @checked(in_array($subject->id, $selected, true))>
                                <label class="chip-option @error('subjects') is-invalid @enderror" for="subject-{{ $subject->id }}">
                                    <i class="bi bi-{{ $subject->icon }}" aria-hidden="true"></i>
                                    <span>{{ $subject->name }}</span>
                                    <i class="bi bi-check-circle-fill chip-check" aria-hidden="true"></i>
                                </label>
                            @endforeach
                        </div>
                        @if ($errors->has('subjects') || $errors->has('subjects.*'))
                            <div class="text-danger small mt-2">{{ $errors->first('subjects') ?: $errors->first('subjects.*') }}</div>
                        @endif
                    </fieldset>
                </section>

                {{-- Fee & cara mengajar --}}
                <section class="card-kt p-4" aria-labelledby="sec-pricing">
                    <h2 class="h6 section-label" id="sec-pricing">{{ __('tutor_profile.sections.pricing') }}</h2>

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="price_per_session" type="number" prefix="Rp" :label="__('tutor_profile.fields.price')"
                                          :value="$profile->price_per_session" :hint="__('tutor_profile.fields.price_hint')"
                                          inputmode="numeric" min="15000" max="500000" step="1000" placeholder="75000" />
                        </div>
                        <div class="col-md-6">
                            <x-form.select name="session_duration" :label="__('tutor_profile.fields.duration')"
                                           :options="$durationOptions" :value="$profile->session_duration"
                                           :hint="__('tutor_profile.fields.duration_hint')" />
                        </div>
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">{{ __('tutor_profile.fields.teaching_mode') }}</legend>
                        <div class="row g-2">
                            @foreach (\App\Enums\TeachingMode::cases() as $mode)
                                <div class="col-sm-4">
                                    <input type="radio" class="btn-check" name="teaching_mode" id="mode-{{ $mode->value }}"
                                           value="{{ $mode->value }}" autocomplete="off" @checked($currentMode === $mode->value)>
                                    <label class="choice-option {{ ['tone-blue', 'tone-green', 'tone-yellow'][$loop->index % 3] }} @error('teaching_mode') is-invalid @enderror" for="mode-{{ $mode->value }}">
                                        <i class="bi bi-{{ $mode->icon() }}" aria-hidden="true"></i>
                                        <span class="fw-semibold">{{ $mode->label() }}</span>
                                        <span class="small text-muted">{{ __('tutor_profile.modes.'.$mode->value) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('teaching_mode')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    {{-- Lokasi hanya muncul untuk mode tatap muka --}}
                    <div data-show-when="teaching_mode" data-show-values="offline,both">
                        <x-form.input name="location" :label="__('tutor_profile.fields.location')" :value="$profile->location"
                                      :placeholder="__('tutor_profile.fields.location_placeholder')"
                                      :hint="__('tutor_profile.fields.location_hint')" maxlength="120" />
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('tutor.dashboard') }}" class="btn btn-light">{{ __('app.actions.cancel') }}</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1" aria-hidden="true"></i> {{ $submitLabel }}
                        </button>
                    </div>
                </section>
            </div>

            {{-- Tips --}}
            <div class="col-xl-4">
                <aside class="card-kt p-4 sidebar-sticky" aria-labelledby="tips-heading">
                    <h2 class="h6 mb-3" id="tips-heading">
                        <i class="bi bi-lightbulb text-warning me-1" aria-hidden="true"></i> {{ __('tutor_profile.tips.title') }}
                    </h2>
                    <ul class="tips-list">
                        @foreach (__('tutor_profile.tips.items') as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </form>
@endsection
