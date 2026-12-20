{{-- Ikon selalu ada di belakang, jadi tetap tampil kalau gambar belum diunggah atau gagal dimuat --}}
<div class="app-cover" aria-hidden="true">
    <span class="app-cover-icon"><i class="bi {{ $app->icon ? 'bi-' . \Illuminate\Support\Str::after($app->icon, 'bi-') : 'bi-grid-1x2' }}"></i></span>
    @if ($app->imageUrl())
        <img class="app-cover-image" src="{{ $app->imageUrl() }}" alt="" onerror="this.remove()">
    @endif
</div>
