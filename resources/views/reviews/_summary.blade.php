{{--
    Ringkasan rating: angka rata-rata + sebaran bintang 5..1.
    Variabel: $average (float|null), $count (int), $distribution (array [bintang => jumlah]),
    $filterUrl (opsional, closure fn(int $stars) => url) untuk membuat baris bisa diklik.
--}}
@php
    $filterUrl = $filterUrl ?? null;
    $active = $active ?? null;
@endphp

<div class="rating-summary">
    <div class="rating-summary-score">
        <div class="rating-big">{{ $average ? number_format($average, 1) : '—' }}</div>
        <x-stars :rating="$average ?? 0" class="rating-star" />
        <div class="small text-muted mt-1">{{ trans_choice('reviews.summary.based_on', $count, ['count' => $count]) }}</div>
    </div>
    <ul class="rating-bars list-unstyled mb-0">
        @for ($stars = 5; $stars >= 1; $stars--)
            @php
                $n = $distribution[$stars] ?? 0;
                $pct = $count ? round($n / $count * 100) : 0;
                $label = __('reviews.summary.row', ['stars' => trans_choice('reviews.stars', $stars, ['count' => $stars]), 'count' => $n]);
            @endphp
            <li>
                @if ($filterUrl && $n > 0)
                    <a href="{{ $filterUrl($stars) }}" class="rating-bar-row @if ($active === $stars) is-active @endif" aria-label="{{ $label }}" @if ($active === $stars) aria-current="true" @endif>
                @else
                    <div class="rating-bar-row" aria-label="{{ $label }}" role="img">
                @endif
                    <span class="rating-bar-label" aria-hidden="true">{{ $stars }} <i class="bi bi-star-fill rating-star"></i></span>
                    <span class="rating-bar-track" aria-hidden="true"><span class="rating-bar-fill" style="width: {{ $pct }}%"></span></span>
                    <span class="rating-bar-count" aria-hidden="true">{{ $n }}</span>
                @if ($filterUrl && $n > 0)
                    </a>
                @else
                    </div>
                @endif
            </li>
        @endfor
    </ul>
</div>
