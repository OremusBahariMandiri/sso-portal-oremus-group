<div class="d-flex align-items-end justify-content-between gap-3 mb-4">
    <div>
        <h4 class="mb-1">Aplikasi Anda</h4>
        <div class="text-muted small">Pilih aplikasi untuk masuk tanpa login ulang.</div>
    </div>
    @if ($accessibleApps->isNotEmpty())
        <span class="app-count"><i class="bi bi-grid-fill"></i> {{ $accessibleApps->count() }} aplikasi</span>
    @endif
</div>

@if ($accessibleApps->isEmpty())
    <div class="empty-state mb-5">
        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
        <h6 class="mb-1">Belum ada aplikasi yang bisa diakses</h6>
        <p class="text-muted mb-0">NRK Anda belum terdaftar di aplikasi manapun. Hubungi admin aplikasi terkait jika merasa seharusnya punya akses.</p>
    </div>
@else
    @foreach (\App\Models\Application::groupByCompany($accessibleApps) as $companyId => $companyApps)
    <section class="company-panel {{ $loop->last ? 'mb-5' : 'mb-4' }}">
    @if ($companyId || ! $loop->first)
        <header class="company-panel-head">
            <span class="company-panel-icon"><i class="bi bi-building"></i></span>
            <h5 class="company-panel-name">{{ $companyApps->first()->company->NamaPrsh ?? 'Lainnya' }}</h5>
            @if ($loop->count > 1)
                <span class="company-panel-count">{{ $companyApps->count() }} aplikasi</span>
            @endif
        </header>
    @endif
    {{-- Satu aplikasi saja: kartu melebar supaya panelnya tidak kosong --}}
    <div class="app-grid {{ $companyApps->count() === 1 ? 'is-single' : '' }}">
        @foreach ($companyApps as $app)
            <div class="app-tile">
                @include('partials.app-cover')
                <div class="app-body">
                    <h6 class="app-name">{{ $app->name }}</h6>
                    @if ($app->activeEnvironment('production'))
                        <a href="{{ route('apps.launch', $app) }}" class="app-open stretched-link" aria-label="Buka Aplikasi {{ $app->name }}">
                            Buka Aplikasi <span class="app-open-arrow"><i class="bi bi-arrow-right"></i></span>
                        </a>
                    @endif
                    {{-- Selain production hanya untuk admin --}}
                    @if (Auth::user()->is_admin)
                        @foreach ($app->sortedEnvironments()->where('is_active', true)->reject->isProduction() as $env)
                            @foreach ($env->baseUrls() as $url)
                                <a href="{{ route('apps.launch', [$app, $env->environment] + ($loop->first ? [] : ['url' => $url])) }}" class="app-env btn btn-sm btn-outline-secondary w-100 mt-2 text-break">
                                    {{ $env->label() }} <i class="bi bi-arrow-up-right ms-1"></i>
                                    @if ($loop->count > 1)<small class="d-block">{{ preg_replace('#^https?://#', '', $url) }}</small>@endif
                                </a>
                            @endforeach
                        @endforeach
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    </section>
    @endforeach
@endif

@if ($deniedApps->isNotEmpty())
    <div class="denied-section">
        <h5 class="mb-1">Aplikasi Lain</h5>
        <p class="text-muted small mb-4">Anda belum punya akses. Hubungi admin aplikasi terkait jika membutuhkannya.</p>
        @foreach (\App\Models\Application::groupByCompany($deniedApps) as $companyId => $companyApps)
        @if ($companyId || ! $loop->first)
            <h6 class="company-heading"><i class="bi bi-building"></i> {{ $companyApps->first()->company->NamaPrsh ?? 'Lainnya' }}</h6>
        @endif
        <div class="row g-3 mb-4">
            @foreach ($companyApps as $app)
            <div class="col-lg-4 col-sm-6">
                <div class="app-denied">
                    @include('partials.app-cover')
                    <div>
                        <div class="app-name">{{ $app->name }}</div>
                        <div class="text-muted small"><i class="bi bi-lock-fill me-1"></i>Tidak Ada Akses</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
@endif
