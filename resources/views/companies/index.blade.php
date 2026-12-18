@extends('layouts.app')
@section('title', 'Master Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Perusahaan</h3>
    <a href="{{ route('companies.create') }}" class="btn btn-primary">+ Tambah Perusahaan</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Kode</th>
                    <th>Nama Perusahaan</th>
                    <th>Singkatan</th>
                    <th>Telp</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                <tr>
                    <td>{{ $companies->firstItem() + $loop->index }}</td>
                    <td>{{ $company->IdKode }}</td>
                    <td>{{ $company->NamaPrsh }}</td>
                    <td>{{ $company->SingkatanPrsh ?? '-' }}</td>
                    <td>{{ $company->TelpPrsh }}</td>
                    <td>
                        <span class="chip {{ $company->is_active ? 'chip-success' : 'chip-muted' }}">{{ $company->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus perusahaan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada data perusahaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $companies->links() }}</div>
@endsection
