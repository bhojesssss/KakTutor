{{--
    Menu samping dashboard, berbeda per role.
    Format item: [route name, ikon bootstrap-icons, key terjemahan, pola route aktif]
    Key array luar = judul kelompok menu ('' berarti tanpa judul).
    $sidebarBadges (dari layouts.dashboard): angka kecil di samping menu, mis. jumlah tutor yang menunggu.
--}}
@php
    $user = auth()->user();
    $dashboardRoute = $user->role->dashboardRoute();
    $sidebarBadges = $sidebarBadges ?? [];

    $menu = match ($user->role) {
        \App\Enums\UserRole::Admin => [
            '' => [
                ['admin.dashboard', 'grid', 'app.nav.dashboard', 'admin.dashboard'],
            ],
            'app.nav.manage' => [
                ['admin.tutors.index', 'patch-check', 'app.nav.tutor_verification', 'admin.tutors.*'],
                ['admin.payments.index', 'receipt', 'app.nav.payments', 'admin.payments.*'],
                ['admin.bookings.index', 'journal-text', 'app.nav.all_bookings', 'admin.bookings.*'],
                ['admin.subjects.index', 'journal-bookmark', 'app.nav.subjects', 'admin.subjects.*'],
                ['admin.users.index', 'people', 'app.nav.users', 'admin.users.*'],
            ],
        ],
        \App\Enums\UserRole::Tutor => [
            '' => [
                ['tutor.dashboard', 'grid', 'app.nav.dashboard', 'tutor.dashboard'],
            ],
            'app.nav.teaching' => [
                ['tutor.profile.edit', 'person-badge', 'app.nav.tutor_profile', 'tutor.profile.*'],
                ['tutor.schedules.index', 'calendar-week', 'app.nav.schedules', 'tutor.schedules.*'],
                ['tutor.bookings.index', 'inbox', 'app.nav.incoming_bookings', 'tutor.bookings.*'],
                ['tutor.reviews.index', 'chat-square-heart', 'app.nav.reviews_received', 'tutor.reviews.*'],
            ],
        ],
        default => [
            '' => [
                ['student.dashboard', 'grid', 'app.nav.dashboard', 'student.dashboard'],
            ],
            'app.nav.learning' => [
                ['tutors.index', 'search', 'app.nav.find_tutor', 'tutors.*'],
                ['student.bookings.index', 'journal-bookmark', 'app.nav.my_bookings', 'student.bookings.*'],
                ['student.reviews.index', 'star', 'app.nav.my_reviews', 'student.reviews.*'],
            ],
        ],
    };
@endphp

<div class="sidebar-user d-flex align-items-center gap-2">
    <x-avatar :user="$user" :size="40" />
    <div class="min-w-0">
        <div class="fw-semibold text-truncate">{{ $user->name }}</div>
        <span class="badge badge-soft">{{ $user->role->label() }}</span>
    </div>
</div>

<nav class="sidebar-nav">
    <ul class="nav flex-column gap-1">
        @foreach ($menu as $section => $items)
            @if ($section !== '')
                <li class="nav-section">{{ __($section) }}</li>
            @endif
            @foreach ($items as [$route, $icon, $label, $pattern])
                @php
                    $active = request()->routeIs($pattern);
                @endphp
                <li class="nav-item">
                    <a class="nav-link @if ($active) active @endif" href="{{ route($route) }}"
                       @if ($active) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ __($label) }}
                        @if (! empty($sidebarBadges[$route]))
                            <span class="nav-badge">{{ $sidebarBadges[$route] }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        @endforeach

        <li class="nav-section">{{ __('app.footer.account') }}</li>
        <li class="nav-item">
            @php
                $active = request()->routeIs('account.*');
            @endphp
            <a class="nav-link @if ($active) active @endif" href="{{ route('account.edit') }}"
               @if ($active) aria-current="page" @endif>
                <i class="bi bi-person-gear" aria-hidden="true"></i> {{ __('app.nav.account') }}
            </a>
        </li>
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link btn btn-link btn-logout border-0">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> {{ __('app.nav.logout') }}
                </button>
            </form>
        </li>
    </ul>
</nav>
