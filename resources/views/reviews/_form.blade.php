{{-- Form tulis / ubah ulasan. Variabel: $action, $review (null = ulasan baru) --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($review)
        @method('PUT')
    @endif

    <x-form.rating name="rating" :label="__('reviews.form.rating')" :value="$review?->rating" />

    <x-form.textarea name="comment" :label="__('reviews.form.comment')" :value="$review?->comment" rows="4" maxlength="1000"
                     :placeholder="__('reviews.form.comment_placeholder')" :hint="__('reviews.form.comment_hint')"
                     data-char-count="comment-count" optional />
    <div class="char-count mt-n2 mb-3" id="comment-count" aria-live="polite"></div>

    <div class="d-flex flex-wrap align-items-center gap-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-send me-1" aria-hidden="true"></i>{{ $review ? __('reviews.form.update') : __('reviews.form.submit') }}
        </button>
        <span class="small text-muted"><i class="bi bi-eye me-1" aria-hidden="true"></i>{{ __('reviews.form.public_note') }}</span>
    </div>
</form>
