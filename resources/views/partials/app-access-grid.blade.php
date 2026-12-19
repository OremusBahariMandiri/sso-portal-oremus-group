<div class="d-flex align-items-center justify-content-between mb-3">
    <div class="section-label mb-0">Aplikasi yang Dapat Diakses</div>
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
                <div class="w-100 mt-auto">
                    @if ($app->activeEnvironment('production'))
                        <a href="{{ route('apps.launch', $app) }}" class="btn btn-primary w-100">
                            Buka Aplikasi <i class="bi bi-arrow-up-right ms-1"></i>
                        </a>
                    @endif
                    {{-- Selain production hanya untuk admin --}}
                    @if (Auth::user()->is_admin)
                        @foreach ($app->sortedEnvironments()->where('is_active', true)->reject->isProduction() as $env)
                            @foreach ($env->baseUrls() as $url)
                                <a href="{{ route('apps.launch', [$app, $env->environment] + ($loop->first ? [] : ['url' => $url])) }}" class="btn btn-sm btn-outline-secondary w-100 mt-2 text-break">
                                    {{ $env->label() }} <i class="bi bi-arrow-up-right ms-1"></i>
                                    @if ($loop->count > 1)<small class="d-block">{{ preg_replace('#^https?://#', '', $url) }}</small>@endif
                                </a>
                            @endforeach
                        @endforeach
                    @endif
                </div>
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
