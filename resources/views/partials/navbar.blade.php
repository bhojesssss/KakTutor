<nav class="navbar navbar-expand-lg navbar-light navbar-kt sticky-top">
    <div class="container-xxl">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
            {{ config('app.name') }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="{{ __('app.nav.toggle_menu') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('home')) active @endif"
                       @if (request()->routeIs('home')) aria-current="page" @endif
                       href="{{ route('home') }}">{{ __('app.nav.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('tutors.*')) active @endif"
                       @if (request()->routeIs('tutors.*')) aria-current="page" @endif
                       href="{{ route('tutors.index') }}">{{ __('app.nav.find_tutor') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#cara-kerja">{{ __('app.nav.how_it_works') }}</a>
                </li>
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register', ['role' => 'tutor']) }}">{{ __('app.nav.become_tutor') }}</a>
                    </li>
                @endguest
            </ul>

            <div class="nav-actions d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                @include('partials.language-switcher')

                @guest
                    <a class="btn btn-light" href="{{ route('login') }}">{{ __('app.nav.login') }}</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">{{ __('app.nav.register') }}</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2 w-100" type="button" id="userMenu"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <x-avatar :user="auth()->user()" :size="28" />
                            <span class="text-truncate" style="max-width: 160px;">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li class="px-3 py-2">
                                <div class="small text-muted">{{ __('app.nav.signed_in_as') }}</div>
                                <div class="fw-semibold">{{ auth()->user()->role->label() }}</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="bi bi-grid me-2"></i>{{ __('app.nav.dashboard') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('account.edit') }}">
                                    <i class="bi bi-person-gear me-2"></i>{{ __('app.nav.account') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>{{ __('app.nav.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
