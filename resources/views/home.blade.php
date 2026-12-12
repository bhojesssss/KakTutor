@extends('layouts.app')

@section('title', __('home.title'))

@section('content')
    @php
        // Judul hero: kata-kata di 'home.hero.highlights' diberi label warna yang dimiringkan.
        // Teks di-escape dulu, baru dibungkus <span>, jadi aman ditampilkan dengan {!! !!}.
        $heroTitle = e(__('home.hero.title'));
        $highlightStyles = [
            ['tone-yellow', '-3deg', ''],
            ['tone-blue', '2deg', ''],
            ['tone-green', '-1.5deg', 'hl-outline'],
        ];
        foreach ((array) __('home.hero.highlights') as $i => $word) {
            [$tone, $rotate, $extra] = $highlightStyles[$i % count($highlightStyles)];
            // Tanda baca setelah kata ikut dibungkus supaya tidak turun sendirian ke baris baru.
            $heroTitle = preg_replace(
                '/'.preg_quote(e($word), '/').'([?.!,:;]*)/u',
                '<span class="text-nowrap"><span class="hl '.$tone.' '.$extra.'" style="--r: '.$rotate.'">'.e($word).'</span>$1</span>',
                $heroTitle,
                1
            );
        }

        $heroIcons = [
            ['fi-1', 'tone-blue', 'journal-bookmark-fill'],
            ['fi-2', 'tone-green', 'chat-dots-fill'],
            ['fi-3', 'tone-red', 'calculator-fill'],
            ['fi-4', 'tone-yellow', 'lightbulb-fill'],
            ['fi-5', 'tone-red', 'code-slash'],
            ['fi-6', 'tone-blue', 'graph-up-arrow'],
        ];
        $stepStyles = [['tone-yellow', '-3deg'], ['tone-blue', '2deg'], ['tone-green', '-2deg']];
        $whyTones = ['tone-blue', 'tone-red', 'tone-yellow', 'tone-green'];
    @endphp

    {{-- HERO --}}
    <section class="hero">
        <div class="shapes" aria-hidden="true">
            <span class="shape shape-circle shape-soft tone-blue shape-a"></span>
            <span class="shape shape-circle shape-soft tone-yellow shape-b"></span>
        </div>

        <div class="container-xxl">
            <div class="hero-head">
                <div class="hero-icons" aria-hidden="true">
                    @foreach ($heroIcons as [$position, $tone, $icon])
                        <span class="float-icon {{ $position }} {{ $tone }}"><i class="bi bi-{{ $icon }}"></i></span>
                    @endforeach
                </div>

                <div class="hero-copy">
                    <span class="hero-chip mb-4">
                        <span class="chip-dot" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
                        {{ __('home.hero.eyebrow') }}
                    </span>
                    <h1 class="hero-title mb-4">{!! $heroTitle !!}</h1>
                    <p class="hero-subtitle mb-4">{{ __('home.hero.subtitle') }}</p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-2 mb-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-cta btn-lg">
                                <span class="btn-arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                                {{ __('home.hero.cta_dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('tutors.index') }}" class="btn btn-cta btn-lg">
                                <span class="btn-arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                                {{ __('home.hero.cta_primary') }}
                            </a>
                            <a href="{{ route('register', ['role' => 'tutor']) }}" class="btn btn-light btn-lg">
                                {{ __('home.hero.cta_secondary') }}
                            </a>
                        @endauth
                    </div>
                    @guest
                        <p class="hero-note mb-0"><i class="bi bi-check2-circle text-success me-1" aria-hidden="true"></i>{{ __('home.hero.note') }}</p>
                    @endguest
                </div>
            </div>

            {{-- Ilustrasi: contoh kartu profil tutor di atas shape berwarna --}}
            <div class="showcase d-none d-md-block" role="img" aria-label="{{ __('home.preview.label') }}">
                <div class="shapes" aria-hidden="true">
                    <span class="shape tone-yellow shape-y"></span>
                    <span class="shape shape-circle tone-blue shape-b"></span>
                    <span class="shape shape-pill tone-green shape-g"></span>
                    <span class="shape shape-circle tone-red shape-r"></span>
                </div>

                <div class="card-kt preview-card" aria-hidden="true">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="avatar tone-red" style="width: 56px; height: 56px; font-size: 1.2rem;">RA</span>
                        <div>
                            <div class="fw-bold">Rani Aulia</div>
                            <div class="small text-muted">{{ __('home.preview.major') }}</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge badge-soft">Calculus I</span>
                        <span class="badge badge-soft-success">Linear Algebra</span>
                        <span class="badge badge-soft-muted"><i class="bi bi-camera-video me-1"></i>{{ \App\Enums\TeachingMode::Online->label() }}</span>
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
                    <span class="btn btn-primary w-100 pe-none">{{ __('home.preview.book') }}</span>
                </div>

                <div class="preview-floating pf-1 tone-green" aria-hidden="true">
                    <span class="float-dot"><i class="bi bi-shield-check"></i></span>
                    {{ __('home.why.items.2.title') }}
                </div>
                <div class="preview-floating pf-2 tone-blue" aria-hidden="true">
                    <span class="float-dot"><i class="bi bi-patch-check-fill"></i></span>
                    {{ __('home.why.items.3.title') }}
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
                        <a href="{{ route('tutors.index', ['subject' => $subject->slug]) }}" class="subject-pill {{ tone($subject->id) }}">
                            <i class="bi bi-{{ $subject->icon }}" aria-hidden="true"></i> {{ $subject->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('tutors.index') }}" class="subject-pill is-more">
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
                    <h2 class="section-title mb-0" id="top-tutors-heading">{{ __('home.top_tutors.title') }}</h2>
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
    <section class="section" id="cara-kerja" aria-labelledby="how-heading">
        <div class="container-xxl">
            <div class="text-center mb-5">
                <h2 class="section-title mx-auto" id="how-heading" style="max-width: 32rem;">{{ __('home.how.title') }}</h2>
            </div>
            <ol class="row g-4 list-unstyled steps-row mb-0">
                @foreach (__('home.how.steps') as $i => $step)
                    @php([$tone, $rotate] = $stepStyles[$i % count($stepStyles)])
                    <li class="col-md-4">
                        <div class="step-card {{ $tone }}" style="--r: {{ $rotate }}">
                            <span class="step-number" aria-hidden="true">{{ $i + 1 }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- KENAPA KAKTUTOR --}}
    <section class="section pt-0" aria-labelledby="why-heading">
        <div class="container-xxl">
            <div class="row g-4 gy-4 align-items-center">
                <div class="col-lg-4">
                    <h2 class="section-title" id="why-heading">{{ __('home.why.title') }}</h2>
                </div>
                <div class="col-lg-8">
                    <div class="row g-4 gy-5">
                        @foreach (__('home.why.items') as $i => $item)
                            <div class="col-sm-6">
                                <div class="feature-row">
                                    <span class="feature-icon {{ $whyTones[$i % count($whyTones)] }}"><i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i></span>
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
                <div class="cta-band">
                    <div class="shapes" aria-hidden="true">
                        <span class="shape shape-circle tone-blue shape-b"></span>
                        <span class="shape shape-pill tone-green shape-g"></span>
                        <span class="shape shape-circle tone-red shape-r"></span>
                        <span class="shape shape-ring shape-w"></span>
                    </div>
                    <div class="cta-content d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                        <div style="max-width: 36rem;">
                            <h2 class="mb-2">{{ __('home.tutor_cta.title') }}</h2>
                            <p class="mb-0">{{ __('home.tutor_cta.text') }}</p>
                        </div>
                        <a href="{{ route('register', ['role' => 'tutor']) }}" class="btn btn-cta btn-lg flex-shrink-0 align-self-start align-self-md-center">
                            <span class="btn-arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                            {{ __('home.tutor_cta.button') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endguest
@endsection
