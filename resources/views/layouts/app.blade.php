<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Portal SSO') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@auth
    @if (auth()->user()->is_admin)
        {{-- ========== TAMPILAN ADMIN: sidebar + topbar ========== --}}
        <div class="app-shell">
            <aside class="sidebar" id="appSidebar">
                <div class="sidebar-brand">
                    <span class="dot"></span> Oremus SSO
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>

                    <div class="sidebar-section-label">Master Data</div>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> User
                    </a>
                    <a href="{{ route('companies.index') }}" class="sidebar-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> Perusahaan
                    </a>
                    <a href="{{ route('departments.index') }}" class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3-fill"></i> Departemen
                    </a>
                    <a href="{{ route('wilker.index') }}" class="sidebar-link {{ request()->routeIs('wilker.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt-fill"></i> Wilker
                    </a>
                    <a href="{{ route('unit-kerja.index') }}" class="sidebar-link {{ request()->routeIs('unit-kerja.*') ? 'active' : '' }}">
                        <i class="bi bi-signpost-split-fill"></i> Unit Kerja
                    </a>
                    <a href="{{ route('applications.index') }}" class="sidebar-link {{ request()->routeIs('applications.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Aplikasi
                    </a>
                </nav>

                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <div class="meta">
                            <div class="name">{{ Auth::user()->name }}</div>
                            <div class="nrk">NRK {{ Auth::user()->NrkKry }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                        @csrf
                        <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                </div>
            </aside>

            <div class="app-main">
                <header class="topbar">
                    <div class="d-flex align-items-center gap-2">
                        <button class="topbar-toggle" onclick="document.getElementById('appSidebar').classList.toggle('is-open')">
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
                <div class="plain-brand"><span class="dot"></span> Oremus SSO</div>

                <div class="dropdown">
                    <a href="#" class="plain-user" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('logout') }}"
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
