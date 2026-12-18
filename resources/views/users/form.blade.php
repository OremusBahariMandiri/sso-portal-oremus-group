@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $userItem->exists ? 'Ubah' : 'Tambah' }} User</h3>

<form method="POST" action="{{ $userItem->exists ? route('users.update', $userItem) : route('users.store') }}">
    @csrf
    @if ($userItem->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Kode User</label>
            <input type="text" name="IdKode" class="form-control" value="{{ old('IdKode', $userItem->IdKode) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">NRK</label>
            <input type="text" name="NrkKry" class="form-control" value="{{ old('NrkKry', $userItem->NrkKry) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $userItem->name) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $userItem->email) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Jabatan</label>
            <input type="text" name="JabatanKry" class="form-control" value="{{ old('JabatanKry', $userItem->JabatanKry) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Password {{ $userItem->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" name="password" class="form-control" {{ $userItem->exists ? '' : 'required' }} autocomplete="new-password">
        </div>
        <div class="col-md-6"></div>

        <div class="col-md-3">
            <label class="form-label">Perusahaan</label>
            <select name="company_id" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach ($companies as $c)
                    <option value="{{ $c->id }}" {{ old('company_id', $userItem->company_id) == $c->id ? 'selected' : '' }}>{{ $c->NamaPrsh }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Departemen</label>
            <select name="department_id" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach ($departments as $d)
                    <option value="{{ $d->id }}" {{ old('department_id', $userItem->department_id) == $d->id ? 'selected' : '' }}>{{ $d->nama_dep }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Wilker</label>
            <select name="wilker_id" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach ($wilker as $w)
                    <option value="{{ $w->id }}" {{ old('wilker_id', $userItem->wilker_id) == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Unit Kerja</label>
            <select name="unit_kerja_id" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach ($unitKerjaList as $uk)
                    <option value="{{ $uk->id }}" {{ old('unit_kerja_id', $userItem->unit_kerja_id) == $uk->id ? 'selected' : '' }}>{{ $uk->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="is_admin" value="1" class="form-check-input" id="is_admin" {{ old('is_admin', $userItem->is_admin) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_admin">Admin Portal</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $userItem->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
