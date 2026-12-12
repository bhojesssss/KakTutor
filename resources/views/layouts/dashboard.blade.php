{{--
    Layout untuk semua halaman setelah login (admin, tutor, murid).
    Halaman anak cukup mengisi:
      @section('title')        judul tab browser
      @section('page-title')   judul besar halaman
      @section('page-subtitle') (opsional) deskripsi singkat
      @section('page-actions') (opsional) tombol di kanan judul
      @section('dashboard')    isi halaman
--}}
@extends('layouts.app')

@section('body-class', 'bg-app')
@section('no-footer', true)

@section('content')
    @php
        // Dihitung sekali di sini karena sidebar dipakai dua kali (desktop & HP).
        $sidebarBadges = \App\Support\SidebarBadges::for(auth()->user());
    @endphp

    {{-- Shape lembut di latar belakang (dekorasi) --}}
    <div class="app-shapes" aria-hidden="true">
        <span class="shape shape-circle shape-soft tone-blue shape-a"></span>
        <span class="shape shape-quarter shape-soft tone-yellow shape-b"></span>
        <span class="shape shape-pill shape-soft tone-green shape-c"></span>
    </div>

    <div class="container-xxl py-4 py-lg-5">
        <div class="row g-4">
            {{-- Sidebar desktop --}}
            <aside class="col-lg-auto dash-aside d-none d-lg-block" aria-label="{{ __('app.nav.dashboard_menu') }}">
                <div class="sidebar-panel sidebar-sticky">
                    @include('partials.sidebar')
                </div>
            </aside>

            <div class="col-lg min-w-0">
                {{-- Tombol buka menu di HP/tablet --}}
                <button class="btn btn-light d-lg-none mb-3" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                    <i class="bi bi-list me-1"></i> {{ __('app.nav.dashboard_menu') }}
                </button>

                <div class="page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                    <div>
                        <h1>@yield('page-title')</h1>
                        @hasSection('page-subtitle')
                            <p class="text-muted mb-0">@yield('page-subtitle')</p>
                        @endif
                    </div>
                    @hasSection('page-actions')
                        <div class="d-flex flex-wrap gap-2">@yield('page-actions')</div>
                    @endif
                </div>

                @yield('dashboard')
            </div>
        </div>
    </div>

    {{-- Sidebar versi HP (offcanvas) --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h2 class="offcanvas-title h6 mb-0" id="sidebarOffcanvasLabel">{{ __('app.nav.dashboard_menu') }}</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('app.actions.close') }}"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('partials.sidebar')
        </div>
    </div>

    @include('partials.confirm-delete-modal')
@endsection
