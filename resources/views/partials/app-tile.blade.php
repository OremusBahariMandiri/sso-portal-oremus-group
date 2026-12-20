{{-- $app, $canOpen, dan $showCompany (opsional: tampilkan nama perusahaan) --}}
<div class="app-tile {{ $canOpen ? '' : 'is-locked' }}" @unless ($canOpen) title="Anda belum punya akses ke aplikasi ini" @endunless>
    @include('partials.app-cover')
    <div class="app-body">
        <h6 class="app-name">{{ $app->name }}</h6>
        @if ($showCompany ?? false)
            <div class="app-company">{{ $app->company->NamaPrsh ?? 'Lainnya' }}</div>
        @endif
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
