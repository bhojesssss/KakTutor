@extends('layouts.app')

@section('title', __('home.title'))

@section('content')
    {{-- HERO --}}
    <section class="hero">
        <div class="container-xxl">
            <div class="row align-items-center g-4 gy-5">
                <div class="col-lg-6">
                    <span class="eyebrow mb-3"><i class="bi bi-people-fill" aria-hidden="true"></i> {{ __('home.hero.eyebrow') }}</span>
                    <h1 class="hero-title mb-3">{{ __('home.hero.title') }}</h1>
                    <p class="hero-subtitle mb-4">{{ __('home.hero.subtitle') }}</p>

                    <div class="d-flex flex-column flex-sm-row gap-2 mb-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                                {{ __('home.hero.cta_dashboard') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        @else
                            <a href="{{ route('tutors.index') }}" class="btn btn-primary btn-lg">
                                {{ __('home.hero.cta_primary') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('register', ['role' => 'tutor']) }}" class="btn btn-light btn-lg">
                                {{ __('home.hero.cta_secondary') }}
                            </a>
                        @endauth
                    </div>
                    @guest
                        <p class="small text-muted mb-0"><i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>{{ __('home.hero.note') }}</p>
                    @endguest
                </div>

                {{-- Ilustrasi: contoh kartu profil tutor --}}
                <div class="col-lg-6 d-none d-md-block">
                    <div class="position-relative" role="img" aria-label="{{ __('home.preview.label') }}">
                        <div class="card-kt preview-card">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <span class="avatar" style="width: 56px; height: 56px; font-size: 1.2rem;">RA</span>
                                <div>
                                    <div class="fw-bold">Rani Aulia</div>
                                    <div class="small text-muted">{{ __('home.preview.major') }}</div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge badge-soft">Calculus I</span>
                                <span class="badge badge-soft">Linear Algebra</span>
                                <span class="badge badge-soft-muted"><i class="bi bi-camera-video me-1" aria-hidden="true"></i>{{ \App\Enums\TeachingMode::Online->label() }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-end border-top border-bottom py-3 mb-3">
                                <div>
                                    <i class="bi bi-star-fill rating-star"></i>
                                    <span class="fw-bold">4.9</span>
                                    <span class="small text-muted">· {{ __('home.preview.reviews', ['count' => 32]) }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-extrabold fs-5">{{ rupiah(75000) }}</span>
                                    <span class="small text-muted">{{ __('home.preview.per_session') }}</span>
                                </div>
                            </div>
                            <div class="small fw-semibold text-muted mb-2">{{ __('home.preview.open_slots') }}</div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="slot-chip is-picked"><i class="bi bi-check2"></i> {{ now()->startOfWeek()->addDay()->translatedFormat('D') }} 14:00</span>
                                <span class="slot-chip">{{ now()->startOfWeek()->addDays(2)->translatedFormat('D') }} 10:00</span>
                                <span class="slot-chip is-picked"><i class="bi bi-check2"></i> {{ now()->startOfWeek()->addDays(3)->translatedFormat('D') }} 16:00</span>
                                <span class="slot-chip">{{ now()->startOfWeek()->addDays(4)->translatedFormat('D') }} 19:00</span>
                            </div>
                            <span class="btn btn-primary w-100 disabled" aria-hidden="true">{{ __('home.preview.book') }}</span>
                        </div>
                        <div class="card-kt preview-floating d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-primary fs-5"></i>
                            <span class="fw-semibold">{{ __('home.why.items.2.title') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MATA KULIAH --}}
    @if ($subjects->isNotEmpty())
        <section class="subjects-band" aria-labelledby="subjects-heading">
            <div class="container-xxl d-flex flex-column flex-lg-row align-items-lg-center gap-3">
                <h2 class="h6 mb-0 text-nowrap" id="subjects-heading">{{ __('home.subjects.title') }}</h2>
                <div class="subject-strip">
                    @foreach ($subjects as $subject)
                        <a href="{{ route('tutors.index', ['subject' => $subject->slug]) }}" class="subject-pill">
                            <i class="bi bi-{{ $subject->icon }}" aria-hidden="true"></i> {{ $subject->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('tutors.index') }}" class="subject-pill fw-semibold text-primary">
                        {{ __('home.subjects.all') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- TUTOR RATING TERTINGGI --}}
    @if ($topTutors->isNotEmpty())
        <section class="section pb-0" aria-labelledby="top-tutors-heading">
            <div class="container-xxl">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                    <div>
                        <span class="eyebrow mb-2">{{ __('home.top_tutors.eyebrow') }}</span>
                        <h2 class="section-title mb-0" id="top-tutors-heading">{{ __('home.top_tutors.title') }}</h2>
                    </div>
                    <a href="{{ route('tutors.index', ['sort' => 'rating']) }}" class="btn btn-light">
                        {{ __('home.top_tutors.all') }} <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="row g-4">
                    @foreach ($topTutors as $tutor)
                        <div class="col-md-6 col-lg-4">
                            @include('tutors._card', ['tutor' => $tutor, 'subject' => null, 'level' => 3])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CARA KERJA --}}
    <section class="section" id="cara-kerja">
        <div class="container-xxl">
            <div class="text-center mb-5">
                <span class="eyebrow mb-2">{{ __('home.how.eyebrow') }}</span>
                <h2 class="section-title">{{ __('home.how.title') }}</h2>
            </div>
            <div class="row g-4">
                @foreach (__('home.how.steps') as $i => $step)
                    <div class="col-md-4">
                        <div class="card-kt step-card">
                            <span class="step-number">{{ $i + 1 }}</span>
                            <h3 class="h5">{{ $step['title'] }}</h3>
                            <p class="text-muted mb-0">{{ $step['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KENAPA KAKTUTOR --}}
    <section class="section pt-0">
        <div class="container-xxl">
            <div class="row g-4 gy-4 align-items-center">
                <div class="col-lg-4">
                    <span class="eyebrow mb-2">{{ __('home.why.eyebrow') }}</span>
                    <h2 class="section-title">{{ __('home.why.title') }}</h2>
                </div>
                <div class="col-lg-8">
                    <div class="row g-4">
                        @foreach (__('home.why.items') as $item)
                            <div class="col-sm-6">
                                <div class="d-flex gap-3">
                                    <span class="feature-icon"><i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i></span>
                                    <div>
                                        <h3 class="h6 mb-1">{{ $item['title'] }}</h3>
                                        <p class="text-muted small mb-0">{{ $item['text'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- AJAKAN JADI TUTOR --}}
    @guest
        <section class="section pt-0">
            <div class="container-xxl">
                <div class="cta-band d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                    <div style="max-width: 36rem;">
                        <h2 class="h3 mb-2">{{ __('home.tutor_cta.title') }}</h2>
                        <p class="mb-0">{{ __('home.tutor_cta.text') }}</p>
                    </div>
                    <a href="{{ route('register', ['role' => 'tutor']) }}" class="btn btn-accent btn-lg flex-shrink-0">
                        {{ __('home.tutor_cta.button') }}
                    </a>
                </div>
            </div>
        </section>
    @endguest
@endsection
