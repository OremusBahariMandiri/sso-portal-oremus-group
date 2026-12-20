@extends('layouts.app')

@php
    $environments = config('sso.environments');
    $configured = $item->environments->keyBy('environment');
    $activeTab = collect($environments)->keys()->first(fn ($key) => $errors->has("environments.{$key}.*"))
        ?? array_key_first($environments);
@endphp

@section('content')
<h3 class="mb-4">{{ $item->exists ? 'Ubah' : 'Tambah' }} Aplikasi</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $item->exists ? route('applications.update', $item) : route('applications.store') }}" enctype="multipart/form-data">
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
                <label class="form-label" for="company_id">Perusahaan</label>
                <select name="company_id" id="company_id" class="form-select @error('company_id') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id', $item->company_id) == $company->id)>{{ $company->NamaPrsh }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Aplikasi dikelompokkan per perusahaan di dashboard.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image">Gambar Aplikasi (opsional)</label>
                <div class="d-flex gap-3 align-items-start">
                    <img id="image-preview" class="app-image-preview" src="{{ $item->imageUrl() }}" alt="Gambar aplikasi" @if (! $item->imageUrl()) hidden @endif>
                    <div class="flex-grow-1">
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/webp">
                        <small class="text-muted">PNG, JPG, atau WebP, maksimal 2 MB. Gunakan gambar persegi (1:1) supaya tampil utuh, rasio lain akan terpotong. Tanpa gambar, dashboard memakai icon.</small>
                        @if ($item->image_path)
                        <div class="form-check mt-1">
                            <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove_image">
                            <label class="form-check-label" for="remove_image">Hapus gambar</label>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktif (ikut dicek saat login user)</label>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Konfigurasi per Environment</div>
        <div class="card-body">
            <p class="text-muted small">Isi hanya environment yang dipakai. User biasa hanya bisa membuka Production; environment lain khusus admin.</p>

            <ul class="nav nav-tabs mb-3" role="tablist">
                @foreach ($environments as $key => $label)
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link {{ $key === $activeTab ? 'active' : '' }}" id="tab-{{ $key }}" data-bs-toggle="tab" data-bs-target="#env-{{ $key }}" role="tab" aria-controls="env-{{ $key }}" aria-selected="{{ $key === $activeTab ? 'true' : 'false' }}">
                        {{ $label }}
                        @if ($errors->has("environments.{$key}.*")) <i class="bi bi-exclamation-circle text-danger"></i> @endif
                    </button>
                </li>
                @endforeach
            </ul>

            <div class="tab-content">
                @foreach ($environments as $key => $label)
                <div class="tab-pane {{ $key === $activeTab ? 'show active' : '' }}" id="env-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}">
                    @include('applications._environment', ['env' => $configured->get($key) ?? new \App\Models\ApplicationEnvironment()])
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('applications.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

<script>
    document.getElementById('image').addEventListener('change', function () {
        if (! this.files[0]) return;
        const preview = document.getElementById('image-preview');
        preview.src = URL.createObjectURL(this.files[0]);
        preview.hidden = false;
    });

    // Secret dibuat di browser supaya admin bisa menyalinnya sebelum disimpan
    document.querySelectorAll('[data-generate-secret]').forEach(function (button) {
        button.addEventListener('click', function () {
            const bytes = crypto.getRandomValues(new Uint8Array(32));
            const input = document.getElementById(button.dataset.generateSecret);
            input.value = Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('');
            input.select();
        });
    });

    document.querySelectorAll('[data-db-connections]').forEach(function (container) {
        const list = container.querySelector('[data-db-connection-list]');
        let nextIndex = Number(container.dataset.nextIndex);

        container.querySelector('[data-add-db-connection]').addEventListener('click', function () {
            const html = container.querySelector('template').innerHTML.replaceAll('__INDEX__', nextIndex++);
            list.insertAdjacentHTML('beforeend', html);
            list.lastElementChild.querySelector('input:not([type=hidden])').focus();
        });

        list.addEventListener('click', function (event) {
            if (event.target.closest('[data-remove-db-connection]') && confirm('Hapus koneksi ini? Baru berlaku setelah disimpan.')) {
                event.target.closest('[data-db-connection]').remove();
            }
        });
    });
</script>
@endsection
