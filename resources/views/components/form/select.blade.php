{{--
    Dropdown + label + error validasi.
    Contoh: <x-form.select name="role" :label="..." :options="['student' => 'Murid', 'tutor' => 'Tutor']" :value="$user->role->value" />
--}}
@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'hint' => null,
    'optional' => false,
])

@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $hasError = $errors->has($name);
    $selected = (string) old($name, $value);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->join(' ');
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($optional)
            <span class="text-muted fw-normal small">({{ __('app.labels.optional') }})</span>
        @endif
    </label>
    <select id="{{ $id }}" name="{{ $name }}"
            {{ $attributes->except('id')->merge(['class' => 'form-select'.($hasError ? ' is-invalid' : '')]) }}
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) aria-invalid="true" @endif>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>
    @enderror
    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
</div>
