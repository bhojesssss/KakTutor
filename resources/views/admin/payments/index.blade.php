@extends('layouts.dashboard')

@section('title', __('payments.title'))
@section('page-title', __('payments.title'))
@section('page-subtitle', __('payments.subtitle'))

@section('dashboard')
    <div class="card-kt">
        <div class="filter-bar border-bottom">
            <nav aria-label="{{ __('payments.title') }}">
                <ul class="nav nav-pills-kt mb-3">
                    @foreach ($tabCounts as $value => $count)
                        <li class="nav-item">
                            <a class="nav-link @if ($tab === $value) active @endif"
                               href="{{ route('admin.payments.index', array_filter(['status' => $value === 'pending' ? null : $value, 'q' => $search])) }}"
                               @if ($tab === $value) aria-current="page" @endif>
                                {{ __('payments.tabs.'.$value) }}<span class="count">{{ $count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form method="GET" action="{{ route('admin.payments.index') }}" role="search">
                @if ($tab !== 'pending')
                    <input type="hidden" name="status" value="{{ $tab }}">
                @endif
                <div class="row g-2">
                    <div class="col-md">
                        <label for="q" class="visually-hidden">{{ __('app.actions.search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                            <input type="search" id="q" name="q" value="{{ $search }}" class="form-control border-start-0 ps-0"
                                   placeholder="{{ __('payments.search_placeholder') }}">
                        </div>
                    </div>
                    <div class="col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-soft flex-fill">{{ __('app.actions.search') }}</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.payments.index', array_filter(['status' => $tab === 'pending' ? null : $tab])) }}" class="btn btn-light flex-fill">{{ __('app.actions.reset') }}</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if ($payments->isEmpty())
            @php
                $emptyKey = $tab === 'pending' && $search === '' ? 'pending' : 'default';
            @endphp
            @if ($search !== '')
                @include('partials.empty-search', ['search' => $search, 'resetUrl' => route('admin.payments.index', ['status' => $tab])])
            @else
                <div class="empty-state">
                    <span class="empty-icon tone-green"><i class="bi bi-{{ $emptyKey === 'pending' ? 'check2-all' : 'receipt' }}" aria-hidden="true"></i></span>
                    <h2 class="h6 mb-1">{{ __('payments.empty.'.$emptyKey) }}</h2>
                    <p class="text-muted small mb-0">{{ __('payments.empty.text') }}</p>
                </div>
            @endif
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('payments.table.booking') }}</th>
                            <th scope="col" class="d-none d-md-table-cell">{{ __('payments.table.student') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell text-end">{{ __('payments.table.amount') }}</th>
                            <th scope="col" class="d-none d-lg-table-cell">{{ __('payments.table.method') }}</th>
                            <th scope="col" class="d-none d-xl-table-cell">{{ __('payments.table.sent') }}</th>
                            <th scope="col" class="d-none d-sm-table-cell">{{ __('payments.table.status') }}</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">{{ __('app.labels.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $matches = $payment->amount === $payment->booking->total_price;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold text-nowrap">{{ $payment->booking->code }}</div>
                                    <div class="small text-muted d-md-none">{{ $payment->booking->student->name }}</div>
                                    <div class="small d-sm-none mt-1">
                                        <span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->label() }}</span>
                                        <span class="ms-1">{{ rupiah($payment->amount) }}</span>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <div class="d-flex align-items-center gap-2">
                                        <x-avatar :user="$payment->booking->student" :size="32" />
                                        <span>{{ $payment->booking->student->name }}</span>
                                    </div>
                                </td>
                                <td class="d-none d-sm-table-cell text-end text-nowrap">
                                    {{ rupiah($payment->amount) }}
                                    @unless ($matches)
                                        <i class="bi bi-exclamation-triangle-fill text-danger ms-1" title="{{ __('payments.show.amount_mismatch', ['total' => rupiah($payment->booking->total_price)]) }}"></i>
                                        <span class="visually-hidden">{{ __('payments.show.amount_mismatch', ['total' => rupiah($payment->booking->total_price)]) }}</span>
                                    @endunless
                                </td>
                                <td class="d-none d-lg-table-cell small">{{ $payment->method->label() }}</td>
                                <td class="d-none d-xl-table-cell small text-muted">{{ $payment->created_at->diffForHumans() }}</td>
                                <td class="d-none d-sm-table-cell">
                                    <span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->label() }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.payments.show', $payment) }}"
                                       class="btn btn-sm {{ $payment->status === \App\Enums\PaymentStatus::Pending ? 'btn-primary' : 'btn-light' }}">
                                        {{ __('payments.review') }}<span class="visually-hidden"> {{ $payment->booking->code }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="pagination-wrap">{{ $payments->links() }}</div>
            @endif
        @endif
    </div>
@endsection
