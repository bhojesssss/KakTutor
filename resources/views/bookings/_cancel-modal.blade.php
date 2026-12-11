{{-- Modal konfirmasi batal booking. Variabel: $action (URL), $text (penjelasan) --}}
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalTitle" aria-hidden="true"
     @if ($errors->has('cancel_reason')) data-show-on-load @endif>
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ $action }}" class="modal-content modal-kt" novalidate>
            @csrf
            @method('PATCH')
            <div class="modal-body p-4">
                <span class="danger-icon mb-3" aria-hidden="true"><i class="bi bi-calendar-x"></i></span>
                <h2 class="h5" id="cancelModalTitle">{{ __('bookings.cancel.title') }}</h2>
                <p class="text-muted">{{ $text }}</p>
                <x-form.textarea name="cancel_reason" :label="__('bookings.cancel.reason')" rows="3" maxlength="255"
                                 :placeholder="__('bookings.cancel.reason_placeholder')" />
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                <button type="submit" class="btn btn-danger">{{ __('bookings.cancel.confirm') }}</button>
            </div>
        </form>
    </div>
</div>
