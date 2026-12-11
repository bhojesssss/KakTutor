@extends('layouts.dashboard')

@section('title', __('schedules.edit_title'))
@section('page-title', __('schedules.edit_title'))
@section('page-subtitle', $schedule->date->translatedFormat('l, d F Y').' · '.$schedule->timeRange())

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
                    'action' => route('tutor.schedules.update', $schedule),
                    'method' => 'PUT',
                ])
            </div>
        </div>
    </div>
@endsection
