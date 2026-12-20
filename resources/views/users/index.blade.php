@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master User</h3>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari NRK / Nama..." value="{{ request('search') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>NRK</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Perusahaan</th>
                    <th>Jabatan</th>
                    <th>Admin</th>
                    <th>User Baru</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>{{ $u->NrkKry }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->company->NamaPrsh ?? '-' }}</td>
                    <td>{{ $u->department->nama_jbt ?? '-' }}</td>
                    <td>
                        @if($u->is_admin)
                            <span class="chip chip-danger">Admin</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($u->is_admin)
                            <span class="text-muted">-</span>
                        @else
                            <span class="chip {{ $u->is_new_user ? 'chip-danger' : 'chip-muted' }}">{{ $u->is_new_user ? 'Ya' : 'Tidak' }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="chip {{ $u->is_active ? 'chip-success' : 'chip-muted' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted">Belum ada data user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
