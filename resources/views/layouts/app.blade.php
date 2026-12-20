<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Portal SSO') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Dijalankan sebelum halaman digambar, supaya sidebar tidak berkedip saat pindah halaman --}}
    <script>
        try { document.documentElement.classList.toggle('sidebar-mini', localStorage.getItem('sidebar-mini') === '1'); } catch (e) {}
    </script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@auth
    @if (auth()->user()->is_admin)
        {{-- ========== TAMPILAN ADMIN: sidebar + topbar ========== --}}
        <div class="app-shell">
            <aside class="sidebar" id="appSidebar">
                <div class="sidebar-brand">
                    @include('partials.portal-icon') <span class="sidebar-text">Oremus SSO</span>
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}" title="Dashboard">
                        <i class="bi bi-grid-1x2-fill"></i> <span class="sidebar-text">Dashboard</span>
                    </a>

                    <div class="sidebar-section-label"><span class="sidebar-text">Master Data</span></div>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" title="User">
                        <i class="bi bi-people-fill"></i> <span class="sidebar-text">User</span>
                    </a>
                    <a href="{{ route('companies.index') }}" class="sidebar-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" title="Perusahaan">
                        <i class="bi bi-building"></i> <span class="sidebar-text">Perusahaan</span>
                    </a>
                    <a href="{{ route('departments.index') }}" class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" title="Departemen">
                        <i class="bi bi-diagram-3-fill"></i> <span class="sidebar-text">Departemen</span>
                    </a>
                    <a href="{{ route('wilker.index') }}" class="sidebar-link {{ request()->routeIs('wilker.*') ? 'active' : '' }}" title="Wilker">
                        <i class="bi bi-geo-alt-fill"></i> <span class="sidebar-text">Wilker</span>
                    </a>
                    <a href="{{ route('unit-kerja.index') }}" class="sidebar-link {{ request()->routeIs('unit-kerja.*') ? 'active' : '' }}" title="Unit Kerja">
                        <i class="bi bi-signpost-split-fill"></i> <span class="sidebar-text">Unit Kerja</span>
                    </a>
                    <a href="{{ route('applications.index') }}" class="sidebar-link {{ request()->routeIs('applications.*') ? 'active' : '' }}" title="Aplikasi">
                        <i class="bi bi-grid-3x3-gap-fill"></i> <span class="sidebar-text">Aplikasi</span>
                    </a>

                    <div class="sidebar-section-label"><span class="sidebar-text">Monitoring</span></div>
                    <a href="{{ route('activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" title="Log Aktivitas">
                        <i class="bi bi-clock-history"></i> <span class="sidebar-text">Log Aktivitas</span>
                    </a>
                </nav>

                <div class="sidebar-footer">
                    <div class="sidebar-user" title="{{ Auth::user()->name }}">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <div class="meta sidebar-text">
                            <div class="name">{{ Auth::user()->name }}</div>
                            <div class="nrk">NRK {{ Auth::user()->NrkKry }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                        @csrf
                        <button type="submit" title="Logout"><i class="bi bi-box-arrow-right"></i> <span class="sidebar-text">Logout</span></button>
                    </form>
                </div>
            </aside>

            <div class="app-main">
                <header class="topbar">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="topbar-toggle" id="sidebarToggle" aria-controls="appSidebar" aria-label="Buka atau kecilkan sidebar" title="Buka atau kecilkan sidebar">
                            <i class="bi bi-list"></i>
                        </button>
                        <div class="topbar-title">@yield('title', 'Dashboard')</div>
                    </div>
                </header>

                <main class="content">
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        {{-- ========== TAMPILAN USER BIASA: polos, tanpa sidebar ========== --}}
        <div class="plain-shell">
            <header class="plain-topbar">
                <a href="{{ route('home') }}" class="plain-brand"><img src="{{ asset('images/logo-obm-240.png') }}" alt="">SSO (Single Sign-On)</a>

                <div class="dropdown">
                    <button type="button" class="plain-user" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ Auth::user()->name }}">
                        <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="plain-user-name">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end plain-menu">
                        <div class="plain-menu-head">
                            <div class="name">{{ Auth::user()->name }}</div>
                            <div class="meta">NRK {{ Auth::user()->NrkKry }}</div>
                            @if (Auth::user()->email)
                                <div class="meta">{{ Auth::user()->email }}</div>
                            @endif
                        </div>
                        @unless (Auth::user()->needsSetup())
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="bi bi-person me-2"></i>Profil
                            </a>
                        @endunless
                        <a class="dropdown-item is-logout" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form-plain').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}
                        </a>
                        <form id="logout-form-plain" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </header>

            <main class="plain-content">
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    @endif
@else
    @yield('content')
@endauth
</body>
</html>
