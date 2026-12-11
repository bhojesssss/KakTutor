@extends('layouts.dashboard')

@section('title', __('users.create_title'))
@section('page-title', __('users.create_title'))
@section('page-subtitle', __('users.create_subtitle'))

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('app.actions.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="row">
        <div class="col-xl-8">
            <div class="card-kt p-4">
                @include('admin.users._form', [
                    'action' => route('admin.users.store'),
                    'method' => 'POST',
                ])
            </div>
        </div>
    </div>
@endsection
