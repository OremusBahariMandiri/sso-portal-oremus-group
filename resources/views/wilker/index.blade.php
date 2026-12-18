@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Wilker (Wilayah Kerja)</h3>
    <a href="{{ route('wilker.create') }}" class="btn btn-primary">+ Tambah Wilker</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Kode</th>
                    <th>Nama Wilker</th>
                    <th>Jumlah Unit Kerja</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wilker as $w)
                <tr>
                    <td>{{ $wilker->firstItem() + $loop->index }}</td>
                    <td>{{ $w->code }}</td>
                    <td>{{ $w->name }}</td>
                    <td><a href="{{ route('unit-kerja.index') }}">{{ $w->unit_kerja_count }} unit</a></td>
                    <td>
                        <span class="chip {{ $w->is_active ? 'chip-success' : 'chip-muted' }}">{{ $w->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('wilker.edit', $w) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('wilker.destroy', $w) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus wilker ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data wilker.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $wilker->links() }}</div>
@endsection
