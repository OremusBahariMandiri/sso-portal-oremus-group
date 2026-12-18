@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Unit Kerja</h3>

<form method="POST" action="{{ $item->exists ? route('unit-kerja.update', $item) : route('unit-kerja.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Wilker</label>
            <select name="wilker_id" class="form-select" required>
                <option value="">-- Pilih Wilker --</option>
                @foreach ($wilker as $w)
                    <option value="{{ $w->id }}" {{ old('wilker_id', $item->wilker_id) == $w->id ? 'selected' : '' }}>
                        {{ $w->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Kode</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
        <div class="col-md-12">
            <label class="form-label">Nama Unit Kerja</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('unit-kerja.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
