@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
</a>
<h3 class="mb-4">Profil</h3>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Data Saya</div>
            <div class="card-body">
                <dl class="profile-data mb-0">
                    @foreach ([
                        'NRK' => $user->NrkKry,
                        'Nama' => $user->name,
                        'Email' => $user->email,
                        'Perusahaan' => $user->company?->NamaPrsh,
                        'Departemen' => $user->department?->nama_dep,
                        'Jabatan' => $user->department?->nama_jbt,
                        'Wilker' => $user->wilker?->name,
                        'Unit Kerja' => $user->unitKerja?->name,
                    ] as $label => $value)
                        <dt>{{ $label }}</dt>
                        <dd>{{ filled($value) ? $value : '-' }}</dd>
                    @endforeach
                </dl>
                <p class="form-text mb-0 mt-3">Hubungi IT Department jika ada data yang perlu diperbaiki.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">Ubah Password</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <input type="text" value="{{ $user->NrkKry }}" autocomplete="username" hidden readonly>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                        @error('current_password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password" aria-describedby="password-help">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                        <div id="password-help" class="form-text">Minimal 8 karakter dan tidak boleh sama dengan NRK.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Ulangi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
