@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="mb-3">
    <h3 class="mb-1">Log Aktivitas</h3>
    <p class="text-muted mb-0">Riwayat login, logout, dan aplikasi yang dibuka user lewat Portal.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="GET" action="{{ route('activity-logs.index') }}" class="row g-2 mb-3 align-items-end">
    <div class="col-xl-3 col-md-4">
        <label class="form-label small" for="search">User</label>
        <input type="text" name="search" id="search" class="form-control" placeholder="Cari NRK / Nama..." value="{{ request('search') }}">
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <label class="form-label small" for="activity">Aktivitas</label>
        <select name="activity" id="activity" class="form-select">
            <option value="">Semua</option>
            @foreach (\App\Models\ActivityLog::LABELS as $value => $label)
                <option value="{{ $value }}" @selected(request('activity') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-xl-2 col-md-4 col-6">
        <label class="form-label small" for="application_id">Aplikasi</label>
        <select name="application_id" id="application_id" class="form-select">
            <option value="">Semua</option>
            @foreach ($applications as $app)
                <option value="{{ $app->id }}" @selected(request('application_id') == $app->id)>{{ $app->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-xl col-md-4 col-6">
        <label class="form-label small" for="from">Dari tanggal</label>
        <input type="date" name="from" id="from" class="form-control" value="{{ request('from') }}">
    </div>
    <div class="col-xl col-md-4 col-6">
        <label class="form-label small" for="to">Sampai tanggal</label>
        <input type="date" name="to" id="to" class="form-control" value="{{ request('to') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-link">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Waktu (WIB)</th>
                    <th>NRK</th>
                    <th>Nama</th>
                    <th>Aktivitas</th>
                    <th>Aplikasi</th>
                    <th>Alamat IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                <tr>
                    <td>{{ $logs->firstItem() + $loop->index }}</td>
                    <td class="text-nowrap">{{ $log->created_at->timezone(config('sso.display_timezone'))->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $log->nrk }}</td>
                    <td>{{ $log->user_name }}</td>
                    <td><span class="chip {{ ['login' => 'chip-success', 'logout' => 'chip-muted', 'launch' => 'chip-danger'][$log->activity] ?? 'chip-muted' }}">{{ $log->label() }}</span></td>
                    <td>
                        {{ $log->application_name ?? '-' }}
                        @if ($log->environment && $log->environment !== \App\Models\ApplicationEnvironment::PRODUCTION)
                            <small class="text-muted">({{ config("sso.environments.{$log->environment}", $log->environment) }})</small>
                        @endif
                    </td>
                    <td title="{{ $log->user_agent }}">{{ $log->ip_address ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada aktivitas yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
