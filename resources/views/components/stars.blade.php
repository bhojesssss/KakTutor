{{-- Bintang rating 1-5, dibulatkan ke 0,5 terdekat. Contoh: <x-stars :rating="4.7" /> --}}
@props(['rating' => 0])

@php
    $rounded = round(((float) $rating) * 2) / 2;
@endphp

<span {{ $attributes->merge(['class' => 'stars']) }} role="img" aria-label="{{ number_format((float) $rating, 1) }}/5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $rounded)
            <i class="bi bi-star-fill" aria-hidden="true"></i>
        @elseif ($i - 0.5 == $rounded)
            <i class="bi bi-star-half" aria-hidden="true"></i>
        @else
            <i class="bi bi-star" aria-hidden="true"></i>
        @endif
    @endfor
</span>
