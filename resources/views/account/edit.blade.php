@extends('layouts.dashboard')

@section('title', __('account.title'))
@section('page-title', __('account.title'))
@section('page-subtitle', __('account.subtitle'))

@section('dashboard')
    <div class="row g-4">
        {{-- Informasi profil --}}
        <div class="col-xl-7">
            <section class="card-kt p-4 h-100" aria-labelledby="profile-heading">
                <h2 class="h5 mb-1" id="profile-heading">{{ __('account.profile.title') }}</h2>
                <p class="text-muted small mb-4">{{ __('account.profile.text') }}</p>

                <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Foto profil --}}
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                        <span id="avatar-preview" class="avatar" style="width: 80px; height: 80px; font-size: 1.6rem;">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="">
                            @else
                                {{ $user->initials }}
                            @endif
                        </span>
                        <div class="flex-grow-1">
                            <label for="avatar" class="form-label">{{ __('account.profile.avatar') }}</label>
                            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('avatar') is-invalid @enderror"
                                   data-preview-target="#avatar-preview" aria-describedby="avatar-hint">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="avatar-hint">{{ __('account.profile.avatar_hint') }}</div>
                            @if ($user->avatar)
                                <button type="button" class="btn btn-link btn-sm text-danger px-0 mt-1"
                                        data-delete-url="{{ route('account.avatar.destroy') }}"
                                        data-delete-title="{{ __('account.profile.remove_confirm') }}"
                                        data-delete-message="{{ __('account.profile.remove_text') }}">
                                    <i class="bi bi-trash me-1" aria-hidden="true"></i>{{ __('account.profile.remove_photo') }}
                                </button>
                            @endif
                        </div>
                    </div>

                    <x-form.input name="name" :label="__('account.profile.name')" :value="$user->name" autocomplete="name" />

                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input name="email" type="email" :label="__('account.profile.email')" :value="$user->email" autocomplete="email" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input name="phone" type="tel" :label="__('account.profile.phone')" :value="$user->phone"
                                          autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx" :optional="! $user->isTutor()" />
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-2">
                        <span class="small text-muted">
                            {{ __('account.role') }}: <span class="badge badge-soft">{{ $user->role->label() }}</span>
                        </span>
                        <button type="submit" class="btn btn-primary">{{ __('app.actions.save_changes') }}</button>
                    </div>
                </form>
            </section>
        </div>

        {{-- Ganti kata sandi --}}
        <div class="col-xl-5">
            <section class="card-kt p-4 h-100" aria-labelledby="password-heading">
                <h2 class="h5 mb-1" id="password-heading">{{ __('account.password.title') }}</h2>
                <p class="text-muted small mb-4">{{ __('account.password.text') }}</p>

                <form method="POST" action="{{ route('account.password') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <x-form.input name="current_password" type="password" :label="__('account.password.current')" autocomplete="current-password" />
                    <x-form.input name="password" type="password" :label="__('account.password.new')"
                                  autocomplete="new-password" :hint="__('auth.register.password_hint')" />
                    <x-form.input name="password_confirmation" type="password" :label="__('account.password.confirm')" autocomplete="new-password" />

                    <button type="submit" class="btn btn-outline-primary w-100 mt-2">{{ __('account.password.submit') }}</button>
                </form>
            </section>
        </div>
    </div>
@endsection
