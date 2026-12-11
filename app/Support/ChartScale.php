<?php

namespace App\Support;

/**
 * Hitung angka sumbu Y yang "bulat" untuk grafik batang sederhana,
 * mis. nilai maksimum 1.240.000 -> [0, 500.000, 1.000.000, 1.500.000].
 */
class ChartScale
{
    /** @return list<int> */
    public static function ticks(int|float $max, int $target = 4): array
    {
        if ($max <= 0) {
            return [0, 1];
        }

        $rough = $max / $target;
        $magnitude = 10 ** floor(log10($rough));
        $step = collect([1, 2, 2.5, 5, 10])
            ->map(fn ($n) => $n * $magnitude)
            ->first(fn ($candidate) => $candidate >= $rough);
        $top = ceil($max / $step) * $step;

        return array_map('intval', range(0, $top, $step));
    }
}
