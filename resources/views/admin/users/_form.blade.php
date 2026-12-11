{{-- Form dipakai bersama oleh halaman tambah & ubah pengguna. Variabel: $user, $action, $method --}}
@php
    $isEdit = $user->exists;
    $isSelf = $isEdit && $user->is(auth()->user());
    $roleOptions = collect(\App\Enums\UserRole::cases())->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all();
@endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <h2 class="h6 text-muted text-uppercase small fw-bold mb-3">{{ __('users.fields.section_account') }}</h2>

    <x-form.input name="name" :label="__('users.fields.name')" :value="$user->name" autocomplete="off" />

    <div class="row">
        <div class="col-md-6">
            <x-form.input name="email" type="email" :label="__('users.fields.email')" :value="$user->email" autocomplete="off" />
        </div>
        <div class="col-md-6">
            <x-form.input name="phone" type="tel" :label="__('users.fields.phone')" :value="$user->phone"
                          inputmode="tel" placeholder="08xxxxxxxxxx" :hint="__('users.fields.phone_hint')" />
        </div>
    </div>

    <x-form.select name="role" :label="__('users.fields.role')" :options="$roleOptions" :value="$user->role?->value"
                   :hint="$isSelf ? __('users.fields.role_self_hint') : null" :disabled="$isSelf" />

    <h2 class="h6 text-muted text-uppercase small fw-bold mt-4 mb-3">{{ __('users.fields.section_security') }}</h2>

    <div class="row">
        <div class="col-md-6">
            <x-form.input name="password" type="password" :label="__('users.fields.password')" autocomplete="new-password"
                          :hint="$isEdit ? __('users.fields.password_edit_hint') : __('users.fields.password_hint')"
                          :optional="$isEdit" />
        </div>
        <div class="col-md-6">
            <x-form.input name="password_confirmation" type="password" :label="__('users.fields.password_confirmation')"
                          autocomplete="new-password" :optional="$isEdit" />
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('admin.users.index') }}" class="btn btn-light">{{ __('app.actions.cancel') }}</a>
        <button type="submit" class="btn btn-primary">{{ __('app.actions.save') }}</button>
    </div>
</form>
