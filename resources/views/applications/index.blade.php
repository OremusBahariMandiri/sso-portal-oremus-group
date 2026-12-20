@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Master Aplikasi</h3>
    <a href="{{ route('applications.create') }}" class="btn btn-primary">+ Tambah Aplikasi</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Kode</th>
                    <th>Nama Aplikasi</th>
                    <th>Perusahaan</th>
                    <th>Environment</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $app)
                <tr>
                    <td>{{ $applications->firstItem() + $loop->index }}</td>
                    <td>{{ $app->code }}</td>
                    <td>
                        @if ($app->imageUrl())<img src="{{ $app->imageUrl() }}" alt="" class="app-thumb me-2" onerror="this.remove()">@endif{{ $app->name }}
                    </td>
                    <td>{{ $app->company->NamaPrsh ?? '-' }}</td>
                    <td>
                        @forelse ($app->sortedEnvironments() as $env)
                            <div class="mb-1">
                                <span class="chip {{ $env->is_active ? 'chip-success' : 'chip-muted' }}">{{ $env->label() }}{{ $env->is_active ? '' : ' (nonaktif)' }}</span>
                                @foreach ($env->baseUrls() as $url)
                                    <a href="{{ $url }}" target="_blank" class="ms-1">{{ $url }}</a>@if (! $loop->last)<br>@endif
                                @endforeach
                            </div>
                        @empty
                            <span class="text-muted">Belum dikonfigurasi</span>
                        @endforelse
                    </td>
                    <td>
                        <span class="chip {{ $app->is_active ? 'chip-success' : 'chip-muted' }}">{{ $app->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('applications.edit', $app) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                        <form action="{{ route('applications.destroy', $app) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aplikasi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada aplikasi terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
