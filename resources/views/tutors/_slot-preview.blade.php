{{-- Daftar slot kosong (hanya tampilan, tanpa form). Variabel: $slotDays --}}
<div class="slot-picker">
    @foreach ($slotDays->take(5) as $daySlots)
        <div class="slot-picker-day">
            <div class="slot-picker-date">{{ $daySlots->first()->date->translatedFormat('l, d M') }}</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($daySlots as $slot)
                    <span class="slot-chip">{{ $slot->timeRange() }}</span>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
