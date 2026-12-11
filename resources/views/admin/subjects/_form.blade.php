{{-- Form dipakai bersama oleh halaman tambah & ubah mata kuliah. Variabel: $subject, $action, $method --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form.input name="name" :label="__('subjects.fields.name')" :value="$subject->name"
                  :hint="__('subjects.fields.name_hint')" maxlength="100" />

    <x-form.textarea name="description" :label="__('subjects.fields.description')" :value="$subject->description"
                     :hint="__('subjects.fields.description_hint')" maxlength="500" rows="3" optional />

    <fieldset class="mb-4">
        <legend class="form-label fs-6">{{ __('subjects.fields.icon') }}</legend>
        <div class="icon-picker">
            @foreach (\App\Models\Subject::ICONS as $icon)
                <input type="radio" class="btn-check" name="icon" id="icon-{{ $icon }}" value="{{ $icon }}"
                       autocomplete="off" @checked(old('icon', $subject->icon) === $icon)>
                <label class="icon-option" for="icon-{{ $icon }}" title="{{ $icon }}">
                    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                    <span class="visually-hidden">{{ $icon }}</span>
                </label>
            @endforeach
        </div>
        @error('icon')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </fieldset>

    <div class="form-check form-switch mb-1">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
               aria-describedby="is_active-hint" @checked(old('is_active', $subject->is_active))>
        <label class="form-check-label fw-semibold" for="is_active">{{ __('subjects.fields.is_active') }}</label>
    </div>
    <div class="form-text mb-3" id="is_active-hint">{{ __('subjects.fields.is_active_hint') }}</div>

    <div class="form-actions">
        <a href="{{ route('admin.subjects.index') }}" class="btn btn-light">{{ __('app.actions.cancel') }}</a>
        <button type="submit" class="btn btn-primary">{{ __('app.actions.save') }}</button>
    </div>
</form>
