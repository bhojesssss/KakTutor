{{--
    Kartu angka ringkas di dashboard.
    Contoh: <x-stat-card icon="star" :value="'4.8'" :label="__('...')" :sub="__('dari 12 ulasan')" />
--}}
@props(['icon', 'value', 'label', 'sub' => null])

<div {{ $attributes->merge(['class' => 'card-kt stat-card']) }}>
    <span class="feature-icon mb-3 d-none d-sm-grid" style="width: 40px; height: 40px; font-size: 1.1rem;">
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    </span>
    <div class="stat-value">{{ $value }}</div>
    <div class="stat-label">{{ $label }}</div>
    @if ($sub)
        <div class="stat-sub">{{ $sub }}</div>
    @endif
</div>
