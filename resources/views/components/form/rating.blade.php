{{--
    Pilihan rating 1-5 bintang (radio, bisa dipakai dengan keyboard).
    Contoh: <x-form.rating name="rating" :label="__('reviews.form.rating')" :value="$review?->rating" />
--}}
@props([
    'name' => 'rating',
    'label',
    'value' => null,
    'hint' => null,
])

@php
    $current = (int) old($name, $value);
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $name.'-hint' : null, $hasError ? $name.'-error' : null])->filter()->join(' ');
@endphp

<fieldset class="mb-3" @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>
    <legend class="form-label fs-6 mb-1">{{ $label }}</legend>
    <div class="star-input @if ($hasError) is-invalid @endif" data-star-input>
        @for ($i = 1; $i <= 5; $i++)
            <input type="radio" class="visually-hidden" name="{{ $name }}" id="{{ $name }}-{{ $i }}" value="{{ $i }}"
                   data-label="{{ __('reviews.rating_labels.'.$i) }}" @checked($current === $i)>
            <label for="{{ $name }}-{{ $i }}" title="{{ __('reviews.rating_labels.'.$i) }}">
                <i class="bi bi-star-fill" aria-hidden="true"></i>
                <span class="visually-hidden">{{ trans_choice('reviews.stars', $i, ['count' => $i]) }}, {{ __('reviews.rating_labels.'.$i) }}</span>
            </label>
        @endfor
        <span class="star-input-text" data-star-text aria-hidden="true">{{ $current ? __('reviews.rating_labels.'.$current) : '' }}</span>
    </div>
    @if ($hint)
        <div id="{{ $name }}-hint" class="form-text">{{ $hint }}</div>
    @endif
    @error($name)
        <div id="{{ $name }}-error" class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</fieldset>
