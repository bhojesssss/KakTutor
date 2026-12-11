{{-- Modal konfirmasi hapus ulasan. Variabel: $review --}}
<div class="modal fade" id="deleteReview-{{ $review->id }}" tabindex="-1" aria-labelledby="deleteReviewTitle-{{ $review->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('student.reviews.destroy', $review) }}" class="modal-content modal-kt">
            @csrf
            @method('DELETE')
            <div class="modal-body p-4">
                <span class="danger-icon mb-3" aria-hidden="true"><i class="bi bi-trash3"></i></span>
                <h2 class="h5" id="deleteReviewTitle-{{ $review->id }}">{{ __('reviews.delete_modal.title') }}</h2>
                <p class="text-muted mb-0">{{ __('reviews.delete_modal.text') }}</p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                <button type="submit" class="btn btn-danger">{{ __('reviews.delete_modal.confirm') }}</button>
            </div>
        </form>
    </div>
</div>
