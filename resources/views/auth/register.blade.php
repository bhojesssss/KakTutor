@extends('layouts.app')

@section('title', __('auth.register.title'))
@section('no-footer', true)

@section('content')
    @php
        $roleOptions = [
            'student' => ['tone' => 'blue', 'icon' => 'mortarboard', 'title' => __('auth.register.role_student')],
            'tutor' => ['tone' => 'green', 'icon' => 'person-video3', 'title' => __('auth.register.role_tutor')],
        ];
        $currentRole = old('role', $selectedRole);
    @endphp

    <div class="auth-wrap">
        <div class="shapes" aria-hidden="true">
            <span class="shape shape-circle shape-soft tone-blue shape-a"></span>
            <span class="shape shape-pill tone-yellow shape-b"></span>
            <span class="shape shape-quarter shape-soft tone-green shape-c"></span>
            <span class="shape shape-circle tone-red shape-d"></span>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card-kt auth-card">
                        <div class="row g-0">
                            {{-- Panel info (hanya desktop) --}}
                            <div class="col-lg-5 d-none d-lg-flex">
                                <div class="auth-side d-flex flex-column justify-content-between w-100">
                                    <div class="shapes" aria-hidden="true">
                                        <span class="shape shape-circle tone-yellow shape-y"></span>
                                        <span class="shape shape-pill tone-green shape-g"></span>
                                        <span class="shape shape-circle tone-red shape-r"></span>
                                        <span class="shape shape-ring shape-w"></span>
                                    </div>
                                    <div>
                                        <span class="brand-mark mb-4" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                                        <h2 class="mb-4">{{ __('auth.register.side_title') }}</h2>
                                        <ul class="list-unstyled d-grid gap-3 mb-0">
                                            @foreach (__('auth.register.side_points') as $point)
                                                <li class="d-flex gap-2"><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>{{ $point }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Form daftar --}}
                            <div class="col-lg-7">
                                <div class="auth-form">
                                    <h1 class="h3 fw-extrabold mb-1">{{ __('auth.register.heading') }}</h1>
                                    <p class="text-muted mb-4">{{ __('auth.register.subheading') }}</p>

                                    <form method="POST" action="{{ route('register.store') }}" novalidate>
                                        @csrf

                                        <fieldset class="mb-4">
                                            <legend class="form-label fs-6">{{ __('auth.register.role_label') }}</legend>
                                            <div class="row g-3">
                                                @foreach ($roleOptions as $value => $option)
                                                    <div class="col-6">
                                                        <input type="radio" class="btn-check @error('role') is-invalid @enderror"
                                                               name="role" id="role-{{ $value }}" value="{{ $value }}"
                                                               autocomplete="off" @checked($currentRole === $value)>
                                                        <label class="role-option tone-{{ $option['tone'] }}" for="role-{{ $value }}">
                                                            <i class="bi bi-{{ $option['icon'] }}" aria-hidden="true"></i>
                                                            <span class="fw-bold">{{ $option['title'] }}</span>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @error('role')
                                                <div class="text-danger small mt-2">{{ $message }}</div>
                                            @enderror
                                        </fieldset>

                                        <x-form.input name="name" :label="__('auth.register.name')" autocomplete="name" />

                                        <div class="row">
                                            <div class="col-md-6">
                                                <x-form.input name="email" type="email" :label="__('auth.register.email')" autocomplete="email" />
                                            </div>
                                            <div class="col-md-6">
                                                <x-form.input name="phone" type="tel" :label="__('auth.register.phone')"
                                                              autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx" />
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <x-form.input name="password" type="password" :label="__('auth.register.password')"
                                                              autocomplete="new-password" :hint="__('auth.register.password_hint')" />
                                            </div>
                                            <div class="col-md-6">
                                                <x-form.input name="password_confirmation" type="password"
                                                              :label="__('auth.register.password_confirmation')" autocomplete="new-password" />
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">{{ __('auth.register.submit') }}</button>
                                    </form>

                                    <p class="text-center text-muted mt-4 mb-0">
                                        {{ __('auth.register.have_account') }}
                                        <a href="{{ route('login') }}" class="fw-semibold">{{ __('auth.register.login_link') }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
