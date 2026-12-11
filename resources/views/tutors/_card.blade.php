{{-- Kartu tutor. Variabel: $tutor, $subject (filter aktif, opsional), $level (tingkat heading, default 2) --}}
@php
    $rating = $tutor->reviews_avg_rating ? number_format($tutor->reviews_avg_rating, 1) : null;
    $subjects = $tutor->subjects;
    $shown = $subjects->take(3);
    $subject = $subject ?? null;
    $level = $level ?? 2;
    $url = route('tutors.show', array_filter(['tutorProfile' => $tutor, 'subject' => $subject?->slug]));
@endphp

<article class="card-kt tutor-card h-100">
    <div class="d-flex gap-3 align-items-center mb-3">
        <x-avatar :user="$tutor->user" :size="52" />
        <div class="min-w-0">
            <h{{ $level }} class="h6 mb-0">
                <a href="{{ $url }}" class="stretched-link text-reset text-decoration-none">{{ $tutor->user->name }}</a>
            </h{{ $level }}>
            <div class="small text-muted text-truncate">{{ $tutor->education }}</div>
            <div class="small mt-1">
                @if ($rating)
                    <i class="bi bi-star-fill rating-star" aria-hidden="true"></i>
                    <span class="fw-semibold">{{ $rating }}</span>
                    <span class="text-muted">({{ trans_choice('browse.card.reviews', $tutor->reviews_count, ['count' => $tutor->reviews_count]) }})</span>
                @else
                    <span class="badge badge-soft-info">{{ __('browse.card.new_tutor') }}</span>
                @endif
            </div>
        </div>
    </div>

    <p class="fw-semibold mb-2 text-clamp-2">{{ $tutor->headline }}</p>

    <div class="d-flex flex-wrap gap-1 mb-3">
        @foreach ($shown as $item)
            <span class="badge {{ $subject?->id === $item->id ? 'badge-soft' : 'badge-soft-muted' }}">{{ $item->name }}</span>
        @endforeach
        @if ($subjects->count() > 3)
            <span class="badge badge-soft-muted">{{ __('browse.card.more_subjects', ['count' => $subjects->count() - 3]) }}</span>
        @endif
    </div>

    <div class="mt-auto pt-3 border-top">
        <div class="d-flex justify-content-between align-items-end gap-2">
            <div>
                <span class="tutor-price">{{ rupiah($tutor->price_per_session) }}</span>
                <span class="small text-muted">{{ __('browse.card.per_session') }}</span>
            </div>
            <span class="small text-muted text-nowrap">
                <i class="bi bi-{{ $tutor->teaching_mode->icon() }} me-1" aria-hidden="true"></i>{{ $tutor->teaching_mode->label() }}
            </span>
        </div>
        <div class="small mt-2 {{ $tutor->next_slot_date ? 'text-primary' : 'text-muted' }}">
            <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>
            @if ($tutor->next_slot_date)
                {{ __('browse.card.next_slot', ['date' => \Illuminate\Support\Carbon::parse($tutor->next_slot_date)->translatedFormat('D, d M')]) }}
                · {{ trans_choice('browse.card.open_slots', $tutor->open_slots_count, ['count' => $tutor->open_slots_count]) }}
            @else
                {{ __('browse.card.no_slot') }}
            @endif
        </div>
    </div>
</article>
