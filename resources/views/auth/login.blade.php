@extends('layouts.app')

@section('content')
{{-- Logo, tagline, dan ikon unit usaha sudah menjadi bagian dari gambar background (layar 1100px ke atas) --}}
<main class="login-page" style="--login-background: url('{{ asset('images/background-login-sso.png') }}')">
    {{-- Hanya layar di bawah 1100px; lazy supaya tidak diunduh saat disembunyikan --}}
    <img class="login-scene" src="{{ asset('images/login-port.svg') }}" alt="" loading="lazy">

    <div class="login-card">
        <div class="login-card-header">
            <div class="login-brand">
                <img src="{{ asset('images/logo-obm.png') }}" alt="" width="1815" height="1548" loading="lazy">
                <div>
                    <div class="login-brand-name">OREMUS</div>
                    <div class="login-brand-sub">GROUP</div>
                </div>
            </div>
        </div>

        <h1>Welcome to<br>Oremus Group SSO</h1>
        <p class="subtitle">Sign in to access all applications</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="NrkKry" class="visually-hidden">Username (NRK)</label>
                <div class="input-group @error('NrkKry') has-validation @enderror">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input id="NrkKry" type="text" class="form-control @error('NrkKry') is-invalid @enderror" name="NrkKry" value="{{ old('NrkKry') }}" required autocomplete="username" autofocus placeholder="Username (NRK)">
                    @error('NrkKry')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="visually-hidden">Password</label>
                <div class="input-group @error('password') has-validation @enderror">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login <i class="bi bi-arrow-right ms-2"></i></button>
        </form>

        <p class="login-footnote"><i class="bi bi-shield-check me-1"></i> PT. Oremus Group &bull; Supported By IT Department &bull; 2026</p>
    </div>
</main>
@endsection
