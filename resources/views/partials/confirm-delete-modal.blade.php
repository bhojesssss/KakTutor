{{--
    Modal konfirmasi hapus yang dipakai bersama.
    Cara pakai di tombol mana pun:
      <button type="button" class="btn ..."
              data-delete-url="{{ route('admin.subjects.destroy', $subject) }}"
              data-delete-title="Hapus mata kuliah?"
              data-delete-message="Data akan dihapus permanen.">Hapus</button>
    JavaScript-nya ada di public/js/app.js.
--}}
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-kt">
            <form method="POST" id="confirmDeleteForm" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <span class="danger-icon mb-3" aria-hidden="true"><i class="bi bi-trash3"></i></span>
                    <h2 class="h5 mb-2" id="confirmDeleteTitle">{{ __('app.confirm.title') }}</h2>
                    <p class="text-muted mb-0" id="confirmDeleteMessage">{{ __('app.confirm.text') }}</p>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0 d-flex flex-column-reverse flex-sm-row gap-2">
                    <button type="button" class="btn btn-light flex-fill m-0" data-bs-dismiss="modal">{{ __('app.actions.cancel') }}</button>
                    <button type="submit" class="btn btn-danger flex-fill m-0">{{ __('app.confirm.yes_delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
