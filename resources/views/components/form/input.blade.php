{{--
    Input form + label + pesan error validasi + teks bantuan.

    Contoh:
      <x-form.input name="email" type="email" :label="__('auth.login.email')" autocomplete="email" />
      <x-form.input name="phone" :label="..." :value="$user->phone" hint="..." optional />
      <x-form.input name="password" type="password" :label="..." />   (otomatis ada tombol lihat sandi)
      <x-form.input name="price" type="number" prefix="Rp" :label="..." />   (teks di depan/belakang input)
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'optional' => false,
    'prefix' => null,
    'suffix' => null,
])

@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '_', $name));
    $hasError = $errors->has($name);
    $describedBy = collect([
        $hint ? $id.'-hint' : null,
        $hasError ? $id.'-error' : null,
    ])->filter()->join(' ');
    $inputClass = 'form-control'.($hasError ? ' is-invalid' : '');
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}
        @if ($optional)
            <span class="text-muted fw-normal small">({{ __('app.labels.optional') }})</span>
        @endif
    </label>

    @if ($type === 'password')
        <div class="input-group has-validation">
            <input type="password" id="{{ $id }}" name="{{ $name }}"
                   {{ $attributes->except('id')->merge(['class' => $inputClass]) }}
                   @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                   @if ($hasError) aria-invalid="true" @endif>
            <button class="btn btn-light" type="button" data-toggle-password="{{ $id }}"
                    aria-label="{{ __('app.actions.show_password') }}" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            @error($name)
                <div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>
            @enderror
        </div>
    @elseif ($prefix || $suffix)
        <div class="input-group has-validation">
            @if ($prefix)
                <span class="input-group-text">{{ $prefix }}</span>
            @endif
            <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}"
                   {{ $attributes->except('id')->merge(['class' => $inputClass]) }}
                   @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                   @if ($hasError) aria-invalid="true" @endif>
            @if ($suffix)
                <span class="input-group-text">{{ $suffix }}</span>
            @endif
            @error($name)
                <div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>
            @enderror
        </div>
    @else
        <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}"
               {{ $attributes->except('id')->merge(['class' => $inputClass]) }}
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               @if ($hasError) aria-invalid="true" @endif>
        @error($name)
            <div class="invalid-feedback" id="{{ $id }}-error">{{ $message }}</div>
        @enderror
    @endif

    @if ($hint)
        <div class="form-text" id="{{ $id }}-hint">{{ $hint }}</div>
    @endif
</div>
