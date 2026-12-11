@extends('layouts.dashboard')

@section('title', __('schedules.create_title'))
@section('page-title', __('schedules.create_title'))
@section('page-subtitle', __('schedules.create_subtitle', ['duration' => duration_label($profile->session_duration)]))

@section('page-actions')
    <a href="{{ route('tutor.schedules.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ __('app.actions.back') }}
    </a>
@endsection

@section('dashboard')
    <div class="row">
        <div class="col-xl-8">
            <div class="card-kt p-4">
                @include('tutor.schedules._form', [
                    'action' => route('tutor.schedules.store'),
                    'method' => 'POST',
                ])
            </div>
        </div>
    </div>
@endsection
