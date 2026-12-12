{{--
    Kartu angka ringkas di dashboard.
    Contoh: <x-stat-card icon="star" tone="yellow" :value="'4.8'" :label="__('...')" :sub="__('dari 12 ulasan')" />
    tone: blue (bawaan), red, yellow, green, purple.
--}}
@props(['icon', 'value', 'label', 'sub' => null, 'tone' => 'blue'])

<div {{ $attributes->merge(['class' => 'card-kt stat-card tone-'.$tone]) }}>
    <span class="stat-icon mb-3 d-none d-sm-grid">
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    </span>
    <div class="stat-value">{{ $value }}</div>
    <div class="stat-label">{{ $label }}</div>
    @if ($sub)
        <div class="stat-sub">{{ $sub }}</div>
    @endif
</div>
