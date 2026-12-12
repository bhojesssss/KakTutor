{{--
    Hasil kosong karena pencarian atau filter, lengkap dengan tombol reset.
    Contoh: @include('partials.empty-search', ['search' => $search, 'resetUrl' => route('admin.bookings.index')])
--}}
<div class="empty-state">
    <span class="empty-icon tone-blue"><i class="bi bi-search" aria-hidden="true"></i></span>
    <h2 class="h6 mb-1">
        {{ ($search ?? '') !== '' ? __('app.empty_search.title', ['q' => $search]) : __('app.empty_search.title_filter') }}
    </h2>
    <p class="text-muted small mb-3">{{ __('app.empty_search.text') }}</p>
    <a href="{{ $resetUrl }}" class="btn btn-light btn-sm">{{ __('app.actions.reset') }}</a>
</div>
