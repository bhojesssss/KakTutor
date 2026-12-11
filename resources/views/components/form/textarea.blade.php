{{--
    Textarea + label + error validasi.
    Contoh: <x-form.textarea name="description" :label="..." :value="$subject->description" rows="4" optional />
--}}
@props([
    'name',
    'label',
    'value' => null,
    'hint' => null,
    'optional' => false,
    'rows' => 4,
])

@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->join(' ');
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($optional)
            <span class="text-muted fw-normal small">({{ __('app.labels.optional') }})</span>
        @endif
    </label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->except('id')->merge(['class' => 'form-control'.($hasError ? ' is-invalid' : '')]) }}
              @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
              @if ($hasError) aria-invalid="true" @endif>{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>
    @enderror
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
</div>
