@extends('layouts.app')

@section('content')
<h3 class="mb-4">{{ $company->exists ? 'Ubah' : 'Tambah' }} Perusahaan</h3>

<form method="POST" action="{{ $company->exists ? route('companies.update', $company) : route('companies.store') }}">
    @csrf
    @if ($company->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Kode Perusahaan</label>
            <input type="text" name="IdKode" class="form-control" value="{{ old('IdKode', $company->IdKode) }}" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Nama Perusahaan</label>
            <input type="text" name="NamaPrsh" class="form-control" value="{{ old('NamaPrsh', $company->NamaPrsh) }}" required>
        </div>

        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="AlamatPrsh" class="form-control" rows="2">{{ old('AlamatPrsh', $company->AlamatPrsh) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Telp</label>
            <input type="text" name="TelpPrsh" class="form-control" value="{{ old('TelpPrsh', $company->TelpPrsh) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Telp 2</label>
            <input type="text" name="TelpPrsh2" class="form-control" value="{{ old('TelpPrsh2', $company->TelpPrsh2) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="EmailPrsh" class="form-control" value="{{ old('EmailPrsh', $company->EmailPrsh) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email 2</label>
            <input type="email" name="EmailPrsh2" class="form-control" value="{{ old('EmailPrsh2', $company->EmailPrsh2) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Website</label>
            <input type="text" name="WebPrsh" class="form-control" value="{{ old('WebPrsh', $company->WebPrsh) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Tanggal Berdiri</label>
            <input type="date" name="TglBerdiri" class="form-control" value="{{ old('TglBerdiri', optional($company->TglBerdiri)->format('Y-m-d')) }}">
        </div>

        <div class="col-md-4">
            <label class="form-label">Bidang Usaha</label>
            <input type="text" name="BidangUsh" class="form-control" value="{{ old('BidangUsh', $company->BidangUsh) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Izin Usaha</label>
            <input type="text" name="IzinUsh" class="form-control" value="{{ old('IzinUsh', $company->IzinUsh) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Golongan Usaha</label>
            <input type="text" name="GolonganUsh" class="form-control" value="{{ old('GolonganUsh', $company->GolonganUsh) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Direktur Utama</label>
            <input type="text" name="DirekturUtm" class="form-control" value="{{ old('DirekturUtm', $company->DirekturUtm) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Direktur</label>
            <input type="text" name="Direktur" class="form-control" value="{{ old('Direktur', $company->Direktur) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Komisaris Utama</label>
            <input type="text" name="KomisarisUtm" class="form-control" value="{{ old('KomisarisUtm', $company->KomisarisUtm) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Komisaris</label>
            <input type="text" name="Komisaris" class="form-control" value="{{ old('Komisaris', $company->Komisaris) }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Induk Perusahaan (opsional)</label>
            <select name="parent_company_id" class="form-select">
                <option value="">-- Tidak ada --</option>
                @foreach ($parents as $p)
                    <option value="{{ $p->id }}" {{ old('parent_company_id', $company->parent_company_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->NamaPrsh }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $company->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
