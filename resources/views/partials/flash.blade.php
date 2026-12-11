{{--
    Notifikasi sukses/gagal dari controller.
    Contoh di controller: return back()->with('success', 'Data tersimpan.');
    Tipe yang didukung: success, error, warning, info.
--}}
@php
    $flashTypes = [
        'success' => 'check-circle-fill',
        'error' => 'x-circle-fill',
        'warning' => 'exclamation-triangle-fill',
        'info' => 'info-circle-fill',
    ];
    $hasFlash = collect(array_keys($flashTypes))->contains(fn ($type) => session()->has($type));
@endphp

@if ($hasFlash || $errors->any())
    <div class="toast-stack" aria-live="polite" aria-atomic="false">
        @foreach ($flashTypes as $type => $icon)
            @if (session()->has($type))
                <div class="toast kt-toast kt-toast-{{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}" aria-atomic="true">
                    <div class="d-flex align-items-start gap-3 p-3">
                        <i class="bi bi-{{ $icon }} toast-icon" aria-hidden="true"></i>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ __('app.flash.'.$type) }}</div>
                            <div class="small text-muted">{{ session($type) }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="{{ __('app.actions.close') }}"></button>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Ringkasan kalau ada error validasi (detailnya tampil di bawah tiap input) --}}
        @if ($errors->any() && ! session()->has('error'))
            <div class="toast kt-toast kt-toast-error" role="alert" aria-atomic="true">
                <div class="d-flex align-items-start gap-3 p-3">
                    <i class="bi bi-x-circle-fill toast-icon" aria-hidden="true"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ __('app.flash.error') }}</div>
                        <div class="small text-muted">{{ __('app.flash.form_invalid') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="{{ __('app.actions.close') }}"></button>
                </div>
            </div>
        @endif
    </div>
@endif
