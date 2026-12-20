<div class="d-flex align-items-end justify-content-between gap-3 mb-4">
    <div>
        <h4 class="mb-1">Daftar Aplikasi</h4>
        <div class="text-muted small">Silahkan memilih aplikasi yang ingin anda akses.</div>
    </div>
    @if ($applications->isNotEmpty())
        <span class="app-count"><i class="bi bi-grid-fill"></i> {{ count($launchableIds) < $applications->count() ? count($launchableIds).' dari '.$applications->count() : $applications->count() }} aplikasi</span>
    @endif
</div>

@if ($applications->isEmpty())
    <div class="empty-state mb-5">
        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
        <h6 class="mb-1">Belum ada aplikasi</h6>
        <p class="text-muted mb-0">Aplikasi akan tampil di sini setelah didaftarkan di Portal.</p>
    </div>
@else
    @if ($launchableIds === [])
        <div class="alert alert-light border">NRK Anda belum terdaftar di aplikasi manapun. Hubungi admin aplikasi terkait jika merasa seharusnya punya akses.</div>
    @endif
    @foreach (\App\Models\Application::groupByCompany($applications) as $companyId => $companyApps)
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
        {{-- Yang bisa dibuka tampil lebih dulu; di dalamnya tetap urut nama --}}
        @foreach ($companyApps->sortBy(fn ($app) => in_array($app->id, $launchableIds) ? 0 : 1) as $app)
            @php($canOpen = in_array($app->id, $launchableIds))
            <div class="app-tile {{ $canOpen ? '' : 'is-locked' }}" @unless ($canOpen) title="Anda belum punya akses ke aplikasi ini" @endunless>
                @include('partials.app-cover')
                <div class="app-body">
                    <h6 class="app-name">{{ $app->name }}</h6>
                    @if (! $canOpen)
                        <div class="app-locked"><i class="bi bi-lock-fill"></i> Tidak Ada Akses</div>
                    @elseif ($app->activeEnvironment('production'))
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
