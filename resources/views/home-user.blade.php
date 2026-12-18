@extends('layouts.app')
@section('title', 'Dashboard')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

@section('content')
<div class="welcome-banner mb-4">
    <div class="welcome-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
    <div class="welcome-text">
        <div class="welcome-greeting">{{ $greeting }},</div>
        <h4 class="welcome-name">{{ Auth::user()->name }}</h4>
        <div class="welcome-meta">
            <span><i class="bi bi-person-badge"></i> {{ Auth::user()->NrkKry }}</span>
            @if(Auth::user()->department->nama_jbt ?? null)
                <span><i class="bi bi-briefcase"></i> {{ Auth::user()->department->nama_jbt }}</span>
            @endif
            @if(Auth::user()->company)
                <span><i class="bi bi-building"></i> {{ Auth::user()->company->NamaPrsh }}</span>
            @endif
        </div>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="section-label mb-0">Aplikasi Anda</div>
    @if ($accessibleApps->isNotEmpty())
        <span class="text-muted small">{{ $accessibleApps->count() }} aplikasi tersedia</span>
    @endif
</div>

@if ($accessibleApps->isEmpty())
    <div class="empty-state mb-5">
        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
        <h6 class="mb-1">Belum ada aplikasi yang bisa diakses</h6>
        <p class="text-muted mb-0">NRK Anda belum terdaftar di aplikasi manapun. Hubungi admin aplikasi terkait jika merasa seharusnya punya akses.</p>
    </div>
@else
    <div class="row g-3 mb-5">
        @foreach ($accessibleApps as $app)
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="app-tile">
                <div class="app-icon"><i class="bi {{ $app->icon ?: 'bi-grid-1x2' }}"></i></div>
                <h6 class="app-name">{{ $app->name }}</h6>
                <span class="chip chip-success mb-3">Akses Aktif</span>
                <a href="{{ route('apps.launch', $app) }}" class="btn btn-primary w-100 mt-auto">
                    Buka Aplikasi <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
@endif

@if ($deniedApps->isNotEmpty())
    <div class="denied-section">
        <div class="section-label mb-3">Aplikasi Lain</div>
        <div class="row g-3">
            @foreach ($deniedApps as $app)
            <div class="col-xl-3 col-md-4 col-sm-6">
                <div class="app-tile is-denied">
                    <div class="app-icon"><i class="bi bi-lock-fill"></i></div>
                    <h6 class="app-name">{{ $app->name }}</h6>
                    <span class="chip chip-muted mb-3">Tidak Ada Akses</span>
                    <button class="btn btn-outline-secondary w-100 mt-auto" disabled>Tidak Tersedia</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
