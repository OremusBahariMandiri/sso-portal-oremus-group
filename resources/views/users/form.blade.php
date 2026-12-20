@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $userItem->exists ? 'Ubah' : 'Tambah' }} User</h3>

<form method="POST" action="{{ $userItem->exists ? route('users.update', $userItem) : route('users.store') }}">
    @csrf
    @if ($userItem->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">NRK</label>
            <input type="text" name="NrkKry" class="form-control" value="{{ old('NrkKry', $userItem->NrkKry) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $userItem->name) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $userItem->email) }}">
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
            <label class="form-label">Nama Departemen</label>
            <select id="nama_dep_select" class="form-select">
                <option value="">-- Pilih --</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jabatan</label>
            <select id="jabatan_select" name="department_id" class="form-select">
                <option value="">-- Pilih Departemen dulu --</option>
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
        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="hidden" name="is_new_user" value="0">
                <input type="checkbox" name="is_new_user" value="1" class="form-check-input" id="is_new_user" {{ old('is_new_user', $userItem->exists ? $userItem->needsSetup() : true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_new_user">User Baru</label>
                <div class="form-text">Wajib ganti password dan isi email saat login. Tidak berlaku untuk admin.</div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

<script>
(function () {
    var departments = @json($departments->map(fn($d) => ['id' => $d->id, 'nama_dep' => $d->nama_dep, 'nama_jbt' => $d->nama_jbt]));
    var selectedDepartmentId = {{ old('department_id', $userItem->department_id) ?: 'null' }};

    var namaDepSelect = document.getElementById('nama_dep_select');
    var jabatanSelect = document.getElementById('jabatan_select');

    // isi opsi nama departemen (unik)
    var seen = {};
    departments.forEach(function (d) {
        if (!seen[d.nama_dep]) {
            seen[d.nama_dep] = true;
            var opt = document.createElement('option');
            opt.value = d.nama_dep;
            opt.textContent = d.nama_dep;
            namaDepSelect.appendChild(opt);
        }
    });

    function populateJabatan(namaDep, preselectId) {
        jabatanSelect.innerHTML = '';
        var placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = namaDep ? '-- Pilih Jabatan --' : '-- Pilih Departemen dulu --';
        jabatanSelect.appendChild(placeholder);

        if (!namaDep) return;

        departments.filter(function (d) { return d.nama_dep === namaDep; }).forEach(function (d) {
            var opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.nama_jbt;
            if (preselectId && parseInt(preselectId) === d.id) {
                opt.selected = true;
            }
            jabatanSelect.appendChild(opt);
        });
    }

    namaDepSelect.addEventListener('change', function () {
        populateJabatan(this.value, null);
    });

    // preselect saat edit
    if (selectedDepartmentId) {
        var current = departments.find(function (d) { return d.id === selectedDepartmentId; });
        if (current) {
            namaDepSelect.value = current.nama_dep;
            populateJabatan(current.nama_dep, selectedDepartmentId);
        }
    }
})();
</script>
@endsection
