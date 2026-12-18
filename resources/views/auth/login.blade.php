@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="auth-panel">
        <div class="panel-brand"><span class="dot"></span> Oremus SSO</div>
        <h2>Satu akun untuk semua aplikasi Oremus Group.</h2>
        <p class="mt-3">Masuk sekali di sini, akses semua aplikasi internal perusahaan Anda tanpa perlu login berulang.</p>
    </div>

    <div class="auth-form-side">
        <div class="auth-form-inner">
            <h3>Masuk ke akun Anda</h3>
            <p class="subtitle">Gunakan NRK dan password perusahaan Anda.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="NrkKry" class="form-label">NRK</label>
                    <input id="NrkKry" type="text" class="form-control @error('NrkKry') is-invalid @enderror" name="NrkKry" value="{{ old('NrkKry') }}" required autocomplete="username" autofocus placeholder="Contoh: 1234567890">

                    @error('NrkKry')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">

                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
            </form>
        </div>
    </div>
</div>
@endsection
