{{--
    Layout halaman error (403, 404, 419, 429, 500, 503).
    Dibuat terpisah dari layout utama karena halaman error bisa muncul
    sebelum session/login siap.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.errors.title.'.$code) }} · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="error-wrap">
        <div class="shapes" aria-hidden="true">
            <span class="shape shape-circle shape-soft tone-blue shape-a"></span>
            <span class="shape shape-pill tone-yellow shape-b"></span>
            <span class="shape shape-quarter shape-soft tone-green shape-c"></span>
            <span class="shape shape-circle tone-red shape-d"></span>
        </div>
        <div class="error-body" style="max-width: 30rem;">
            <a class="d-inline-flex align-items-center gap-2 fw-extrabold text-dark text-decoration-none mb-4" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                {{ config('app.name') }}
            </a>
            <div class="error-code mb-3" aria-hidden="true">@foreach (str_split((string) $code) as $digit)<span>{{ $digit }}</span>@endforeach</div>
            <span class="visually-hidden">{{ $code }}</span>
            <h1 class="h3 mb-2">{{ __('app.errors.title.'.$code) }}</h1>
            @php
                // Pesan khusus dari abort(403, '...') ditampilkan kalau ada,
                // kecuali pesan bawaan Laravel yang masih berbahasa Inggris.
                $customMessage = ($code === '403' && isset($exception)) ? $exception->getMessage() : '';
                if ($customMessage === 'This action is unauthorized.') {
                    $customMessage = '';
                }
            @endphp
            <p class="text-muted mb-4">{{ $customMessage ?: __('app.errors.text.'.$code) }}</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-primary">{{ __('app.actions.back_home') }}</a>
                <button type="button" class="btn btn-light" onclick="history.back()">{{ __('app.actions.back') }}</button>
            </div>
        </div>
    </main>
</body>
</html>
