{{-- Form tambah & ubah slot. Variabel: $schedule, $profile, $action, $method --}}
@php
    $isEdit = $schedule->exists;
    $duration = $profile->session_duration;
    $weekOptions = ['1' => __('schedules.fields.weeks_once')];
    foreach (range(2, \App\Http\Requests\Tutor\ScheduleRequest::MAX_WEEKS) as $count) {
        $weekOptions[(string) $count] = __('schedules.fields.weeks_option', ['count' => $count]);
    }
@endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row">
        <div class="col-sm-6">
            <x-form.input name="date" type="date" :label="__('schedules.fields.date')"
                          :value="$schedule->date?->toDateString()" :hint="__('schedules.fields.date_hint')"
                          :min="today()->toDateString()" :max="\App\Http\Requests\Tutor\ScheduleRequest::maxDate()->toDateString()" />
        </div>
        <div class="col-sm-6">
            <x-form.input name="start_time" type="time" :label="__('schedules.fields.start_time')"
                          :value="$schedule->start_time ? substr($schedule->start_time, 0, 5) : null"
                          :hint="__('schedules.fields.start_time_hint')" step="900"
                          data-end-preview="end-preview" :data-duration="$duration" />
            <p class="end-time-preview" id="end-preview" aria-live="polite" hidden>
                <i class="bi bi-flag me-1" aria-hidden="true"></i>
                {{ __('schedules.fields.end_preview') }} <strong data-end-time></strong> ({{ duration_label($duration) }})
            </p>
        </div>
    </div>

    @unless ($isEdit)
        <x-form.select name="weeks" :label="__('schedules.fields.weeks')" :options="$weekOptions" value="1"
                       :hint="__('schedules.fields.weeks_hint')" />
    @endunless

    <div class="form-actions">
        <a href="{{ route('tutor.schedules.index') }}" class="btn btn-light">{{ __('app.actions.cancel') }}</a>
        <button type="submit" class="btn btn-primary">{{ __('app.actions.save') }}</button>
    </div>
</form>
