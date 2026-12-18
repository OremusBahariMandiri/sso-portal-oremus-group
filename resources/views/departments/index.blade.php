@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Departemen</h3>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">+ Tambah Departemen</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Kode</th>
                    <th>Nama Departemen</th>
                    <th>Singkatan</th>
                    <th>Nama Jabatan</th>
                    <th>Singkatan Jabatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $dept)
                <tr>
                    <td>{{ $departments->firstItem() + $loop->index }}</td>
                    <td>{{ $dept->kode_dep }}</td>
                    <td>{{ $dept->nama_dep }}</td>
                    <td>{{ $dept->singkatan_dep ?? '-' }}</td>
                    <td>{{ $dept->nama_jbt }}</td>
                    <td>{{ $dept->singkatan_jbt ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus departemen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada data departemen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $departments->links() }}</div>
@endsection
