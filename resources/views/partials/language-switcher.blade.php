@php($currentLocale = app()->getLocale())
<div class="dropdown">
    <button class="btn btn-light d-flex align-items-center gap-2 w-100" type="button" id="languageMenu"
            data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('app.nav.language') }}">
        <i class="bi bi-translate"></i>
        <span class="fw-semibold">{{ strtoupper($currentLocale) }}</span>
        <i class="bi bi-chevron-down small text-muted"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageMenu">
        @foreach (config('app.supported_locales') as $code => $label)
            <li>
                <a class="dropdown-item d-flex align-items-center justify-content-between gap-3 @if ($code === $currentLocale) active @endif"
                   href="{{ route('locale.switch', $code) }}" lang="{{ $code }}"
                   @if ($code === $currentLocale) aria-current="true" @endif>
                    <span><span class="fw-semibold me-2">{{ strtoupper($code) }}</span>{{ $label }}</span>
                    @if ($code === $currentLocale)
                        <i class="bi bi-check2"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>
