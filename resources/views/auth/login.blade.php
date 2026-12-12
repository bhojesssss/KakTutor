@extends('layouts.app')

@section('title', __('auth.login.title'))
@section('no-footer', true)

@section('content')
    <div class="auth-wrap">
        <div class="shapes" aria-hidden="true">
            <span class="shape shape-circle shape-soft tone-blue shape-a"></span>
            <span class="shape shape-pill tone-yellow shape-b"></span>
            <span class="shape shape-quarter shape-soft tone-green shape-c"></span>
            <span class="shape shape-circle tone-red shape-d"></span>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-7 col-lg-5">
                    <div class="card-kt auth-form">
                        <h1 class="h3 fw-extrabold mb-1">{{ __('auth.login.heading') }}</h1>
                        <p class="text-muted mb-4">{{ __('auth.login.subheading') }}</p>

                        <form method="POST" action="{{ route('login.store') }}" novalidate>
                            @csrf

                            <x-form.input name="email" type="email" :label="__('auth.login.email')"
                                          autocomplete="email" autofocus />

                            <x-form.input name="password" type="password" :label="__('auth.login.password')"
                                          autocomplete="current-password" />

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"
                                       @checked(old('remember'))>
                                <label class="form-check-label" for="remember">{{ __('auth.login.remember') }}</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-lg">{{ __('auth.login.submit') }}</button>
                        </form>

                        <p class="text-center text-muted mt-4 mb-0">
                            {{ __('auth.login.no_account') }}
                            <a href="{{ route('register') }}" class="fw-semibold">{{ __('auth.login.register_link') }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
