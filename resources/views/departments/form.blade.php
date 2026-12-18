@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $department->exists ? 'Ubah' : 'Tambah' }} Departemen</h3>

<form method="POST" action="{{ $department->exists ? route('departments.update', $department) : route('departments.store') }}">
    @csrf
    @if ($department->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">ID Kode</label>
            <input type="text" name="id_kode" class="form-control" value="{{ old('id_kode', $department->id_kode) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Kode Departemen</label>
            <input type="text" name="kode_dep" class="form-control" value="{{ old('kode_dep', $department->kode_dep) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Singkatan Departemen</label>
            <input type="text" name="singkatan_dep" class="form-control" value="{{ old('singkatan_dep', $department->singkatan_dep) }}">
        </div>
        <div class="col-md-12">
            <label class="form-label">Nama Departemen</label>
            <input type="text" name="nama_dep" class="form-control" value="{{ old('nama_dep', $department->nama_dep) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Jabatan</label>
            <input type="text" name="nama_jbt" class="form-control" value="{{ old('nama_jbt', $department->nama_jbt) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Singkatan Jabatan</label>
            <input type="text" name="singkatan_jbt" class="form-control" value="{{ old('singkatan_jbt', $department->singkatan_jbt) }}">
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
