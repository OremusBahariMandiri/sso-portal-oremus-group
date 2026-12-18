@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Wilker</h3>

<form method="POST" action="{{ $item->exists ? route('wilker.update', $item) : route('wilker.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Wilker</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('wilker.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
