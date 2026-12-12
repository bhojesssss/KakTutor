<footer class="footer-kt">
    <div class="container-xxl">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="d-inline-flex align-items-center gap-2 fw-extrabold text-dark mb-2 text-decoration-none" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                    {{ config('app.name') }}
                </a>
                <p class="text-muted mb-0" style="max-width: 26rem;">{{ __('app.footer.about') }}</p>
            </div>
            <div class="col-6 col-lg-3 offset-lg-1">
                <div class="footer-heading">{{ __('app.footer.explore') }}</div>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('home') }}">{{ __('app.nav.home') }}</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja">{{ __('app.nav.how_it_works') }}</a></li>
                    <li><a href="{{ route('register', ['role' => 'tutor']) }}">{{ __('app.nav.become_tutor') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <div class="footer-heading">{{ __('app.footer.account') }}</div>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    @guest
                        <li><a href="{{ route('login') }}">{{ __('app.nav.login') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('app.nav.register') }}</a></li>
                    @else
                        <li><a href="{{ route('dashboard') }}">{{ __('app.nav.dashboard') }}</a></li>
                        <li><a href="{{ route('account.edit') }}">{{ __('app.nav.account') }}</a></li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 border-top mt-4 pt-4 small text-muted">
            <span class="d-inline-flex align-items-center gap-2">
                <span class="footer-dots" aria-hidden="true">
                    <span class="tone-blue"></span><span class="tone-red"></span><span class="tone-yellow"></span><span class="tone-green"></span>
                </span>
                &copy; {{ now()->year }} {{ config('app.name') }}
            </span>
            <span>{{ __('app.footer.project') }}</span>
        </div>
    </div>
</footer>
