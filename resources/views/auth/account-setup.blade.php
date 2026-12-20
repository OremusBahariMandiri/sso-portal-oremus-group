@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h3>Lengkapi akun Anda</h3>
                <p class="text-muted">Ini login pertama Anda. Isi email dan ganti password sebelum masuk ke aplikasi.</p>

                <form method="POST" action="{{ route('account.setup.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nrk" class="form-label">NRK</label>
                        <input id="nrk" type="text" class="form-control" value="{{ $user->NrkKry }}" autocomplete="username" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="email" autofocus>
                        @error('email')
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

                    <button type="submit" class="btn btn-primary w-100 py-2">Simpan dan Lanjutkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
