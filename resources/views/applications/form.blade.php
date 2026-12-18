@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Aplikasi</h3>

<form method="POST" action="{{ $item->exists ? route('applications.update', $item) : route('applications.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div class="card mb-3">
        <div class="card-header">Informasi Umum</div>
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Aplikasi</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}" required placeholder="siskav2">
            </div>
            <div class="col-md-5">
                <label class="form-label">Nama Aplikasi</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required placeholder="Siskav2">
            </div>
            <div class="col-md-4">
                <label class="form-label">Icon (opsional, nama bootstrap-icon)</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $item->icon) }}" placeholder="laptop">
            </div>

            <div class="col-md-6">
                <label class="form-label">Base URL Aplikasi</label>
                <input type="text" name="base_url" class="form-control" value="{{ old('base_url', $item->base_url) }}" required placeholder="https://siskav2.oremus.id">
            </div>
            <div class="col-md-6">
                <label class="form-label">Callback Path</label>
                <input type="text" name="callback_path" class="form-control" value="{{ old('callback_path', $item->callback_path ?: '/sso/callback') }}">
            </div>

            <div class="col-md-12">
                <div class="form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktif (ikut dicek saat login user)</label>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Koneksi Database Aplikasi (untuk cek NRK)</div>
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label">Driver</label>
                <select name="db_connection" class="form-select">
                    @foreach (['mysql','pgsql','sqlite'] as $drv)
                        <option value="{{ $drv }}" {{ old('db_connection', $item->db_connection ?: 'mysql') == $drv ? 'selected' : '' }}>{{ $drv }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">DB Host</label>
                <input type="text" name="db_host" class="form-control" value="{{ old('db_host', $item->db_host) }}" placeholder="127.0.0.1">
            </div>
            <div class="col-md-4">
                <label class="form-label">DB Port</label>
                <input type="text" name="db_port" class="form-control" value="{{ old('db_port', $item->db_port ?: 3306) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Nama Database</label>
                <input type="text" name="db_database" class="form-control" value="{{ old('db_database', $item->db_database) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">DB Username</label>
                <input type="text" name="db_username" class="form-control" value="{{ old('db_username', $item->db_username) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">DB Password {{ $item->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="db_password" class="form-control" autocomplete="new-password">
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Tabel User di Aplikasi Tsb</label>
                <input type="text" name="db_table" class="form-control" value="{{ old('db_table', $item->db_table ?: 'users') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Kolom NRK di Tabel Tsb</label>
                <input type="text" name="db_identity_column" class="form-control" value="{{ old('db_identity_column', $item->db_identity_column ?: 'nrk') }}">
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Secret Key (untuk tanda tangan redirect SSO)</div>
        <div class="card-body">
            <label class="form-label">Secret Key {{ $item->exists ? '(kosongkan jika tidak diubah)' : '(kosongkan untuk digenerate otomatis)' }}</label>
            <input type="text" name="secret_key" class="form-control" placeholder="{{ $item->exists ? '••••••••••••••••' : 'Akan digenerate otomatis jika kosong' }}">
            <small class="text-muted">Secret ini harus disalin ke file `.env` aplikasi tujuan sebagai `SSO_SECRET`.</small>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('applications.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
