{{--
    Grafik batang: nilai pembayaran diterima per minggu (satu seri, satu warna).
    Variabel: $weekly (koleksi [from, to, amount, count, current]), $ticks (angka sumbu Y, naik).
    Setiap batang bisa difokus dengan keyboard; nilai juga tersedia di tabel di bawahnya.
--}}
@php
    $top = max(end($ticks), 1);
    $maxAmount = $weekly->max('amount');
    $range = fn ($week) => __('dashboard.admin.chart.week', [
        'from' => $week['from']->translatedFormat('d M'),
        'to' => $week['to']->translatedFormat('d M'),
    ]);
@endphp

<div class="col-chart">
    <div class="col-chart-plot">
        @foreach ($ticks as $tick)
            <div class="col-chart-grid" style="bottom: {{ $tick / $top * 100 }}%" aria-hidden="true">
                <span class="col-chart-tick">{{ rupiah_compact($tick, false) }}</span>
            </div>
        @endforeach

        <ul class="col-chart-bars list-unstyled mb-0" aria-label="{{ __('dashboard.admin.chart.title') }}">
            @foreach ($weekly as $week)
                @php
                    $pct = round($week['amount'] / $top * 100, 2);
                    $label = $range($week).($week['current'] ? ' ('.__('dashboard.admin.chart.this_week').')' : '');
                    $payments = trans_choice('dashboard.admin.chart.payments', $week['count'], ['count' => $week['count']]);
                @endphp
                <li class="col-chart-slot @if ($week['current']) is-current @endif" style="--h: {{ $pct }}%" tabindex="0">
                    <span class="visually-hidden">{{ $label }}: {{ rupiah($week['amount']) }}, {{ $payments }}</span>
                    @if ($maxAmount > 0 && $week['amount'] === $maxAmount)
                        <span class="col-chart-value" aria-hidden="true">{{ rupiah_compact($week['amount']) }}</span>
                    @endif
                    <span class="col-chart-bar" aria-hidden="true"></span>
                    <span class="col-chart-tip" aria-hidden="true">
                        <strong>{{ rupiah($week['amount']) }}</strong>
                        <span>{{ $label }}</span>
                        <span>{{ $payments }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="col-chart-x" aria-hidden="true">
        @foreach ($weekly as $week)
            <span>{{ $week['current'] ? __('dashboard.admin.chart.this_week') : $week['from']->translatedFormat('d M') }}</span>
        @endforeach
    </div>
</div>

<details class="chart-table mt-3">
    <summary>{{ __('dashboard.admin.chart.table') }}</summary>
    <div class="table-responsive mt-2">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">{{ __('dashboard.admin.chart.col_week') }}</th>
                    <th scope="col" class="text-end">{{ __('dashboard.admin.chart.col_count') }}</th>
                    <th scope="col" class="text-end">{{ __('dashboard.admin.chart.col_amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($weekly as $week)
                    <tr>
                        <td>{{ $range($week) }}</td>
                        <td class="text-end">{{ $week['count'] }}</td>
                        <td class="text-end">{{ rupiah($week['amount']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</details>
