<?php

/*
|--------------------------------------------------------------------------
| Fungsi bantu global
|--------------------------------------------------------------------------
| Didaftarkan lewat "autoload.files" di composer.json.
*/

if (! function_exists('rupiah')) {
    /**
     * Format angka ke Rupiah, contoh: rupiah(75000) -> "Rp75.000".
     * (Ekstensi PHP intl tidak aktif di XAMPP, jadi pakai number_format.)
     */
    function rupiah(int|float|null $amount): string
    {
        $separator = app()->getLocale() === 'en' ? ',' : '.';

        return 'Rp'.number_format((float) $amount, 0, '', $separator);
    }
}

if (! function_exists('duration_label')) {
    /**
     * Format durasi menit, contoh: 90 -> "1 jam 30 menit" / "1 hr 30 min".
     */
    function duration_label(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return collect([
            $hours ? trans_choice('app.time.hours', $hours, ['count' => $hours]) : null,
            $rest ? trans_choice('app.time.minutes', $rest, ['count' => $rest]) : null,
        ])->filter()->join(' ');
    }
}

if (! function_exists('rupiah_compact')) {
    /**
     * Rupiah ringkas untuk kartu statistik & sumbu grafik,
     * contoh: 3450000 -> "Rp3,45 jt" (ID) / "Rp3.45M" (EN). Tanpa awalan: rupiah_compact(500000, false) -> "500 rb".
     */
    function rupiah_compact(int|float|null $amount, bool $prefix = true): string
    {
        $amount = (float) $amount;
        $en = app()->getLocale() === 'en';
        $decimal = $en ? '.' : ',';
        $units = $en ? [[1e9, 'B'], [1e6, 'M'], [1e3, 'K']] : [[1e9, ' M'], [1e6, ' jt'], [1e3, ' rb']];

        foreach ($units as [$size, $suffix]) {
            if (abs($amount) >= $size) {
                $value = $amount / $size;
                $decimals = $value < 10 ? 2 : ($value < 100 ? 1 : 0);
                $text = number_format($value, $decimals, $decimal, '');
                if ($decimals) {
                    $text = rtrim(rtrim($text, '0'), $decimal);
                }

                return ($prefix ? 'Rp' : '').$text.$suffix;
            }
        }

        return $prefix ? rupiah($amount) : number_format($amount, 0, '', $en ? ',' : '.');
    }
}

if (! function_exists('tone')) {
    /**
     * Kelas warna (tone-blue/red/yellow/green) yang stabil untuk satu data,
     * mis. avatar user atau ikon mata kuliah: tone($user->id) selalu memberi warna yang sama.
     */
    function tone(int|string|null $seed): string
    {
        $tones = ['blue', 'red', 'yellow', 'green'];
        $index = is_numeric($seed) ? (int) $seed : crc32((string) $seed);

        return 'tone-'.$tones[abs($index) % count($tones)];
    }
}
