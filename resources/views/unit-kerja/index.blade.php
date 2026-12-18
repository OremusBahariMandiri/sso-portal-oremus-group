@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Unit Kerja</h3>
    <a href="{{ route('unit-kerja.create') }}" class="btn btn-primary">+ Tambah Unit Kerja</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Kode</th>
                    <th>Nama Unit Kerja</th>
                    <th>Wilker</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($unitKerja as $u)
                <tr>
                    <td>{{ $unitKerja->firstItem() + $loop->index }}</td>
                    <td>{{ $u->code }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->wilker->name ?? '-' }}</td>
                    <td>
                        <span class="chip {{ $u->is_active ? 'chip-success' : 'chip-muted' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('unit-kerja.edit', $u) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('unit-kerja.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit kerja ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data unit kerja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $unitKerja->links() }}</div>
@endsection
