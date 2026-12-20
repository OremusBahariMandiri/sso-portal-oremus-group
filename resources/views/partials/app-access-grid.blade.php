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
    @php
        $companies = \App\Models\Application::groupByCompany($applications);
        // Admin bisa membuka semuanya, jadi ringkasan ini hanya akan mengulang daftar di bawahnya
        $myApps = Auth::user()->is_admin ? collect() : $companies->flatten(1)->whereIn('id', $launchableIds);
    @endphp
    @if ($myApps->isNotEmpty())
    <section class="company-panel is-mine mb-4">
        <header class="company-panel-head">
            <span class="company-panel-icon"><i class="bi bi-shield-check"></i></span>
            <h5 class="company-panel-name">Aplikasi Sesuai Akses Anda</h5>
            <span class="company-panel-count">{{ $myApps->count() }} aplikasi</span>
        </header>
        <div class="app-grid {{ $myApps->count() === 1 ? 'is-single' : '' }}">
            @foreach ($myApps as $app)
                @include('partials.app-tile', ['canOpen' => true, 'showCompany' => true])
            @endforeach
        </div>
    </section>
    @endif
    @foreach ($companies as $companyId => $companyApps)
    <section class="company-panel {{ $loop->last ? 'mb-5' : 'mb-4' }}">
    @if ($companyId || ! $loop->first || $myApps->isNotEmpty())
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
            @include('partials.app-tile')
        @endforeach
    </div>
    </section>
    @endforeach
@endif
