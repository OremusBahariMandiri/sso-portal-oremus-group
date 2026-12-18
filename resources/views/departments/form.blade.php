@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $department->exists ? 'Ubah' : 'Tambah' }} Departemen</h3>

<form method="POST" action="{{ $department->exists ? route('departments.update', $department) : route('departments.store') }}">
    @csrf
    @if ($department->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Perusahaan</label>
            <select name="company_id" class="form-select" required>
                <option value="">-- Pilih Perusahaan --</option>
                @foreach ($companies as $c)
                    <option value="{{ $c->id }}" {{ old('company_id', $department->company_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->NamaPrsh }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $department->code) }}" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $department->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
        <div class="col-md-12">
            <label class="form-label">Nama Departemen</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
