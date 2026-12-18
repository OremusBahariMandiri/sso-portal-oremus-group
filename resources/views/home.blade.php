@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Perusahaan</div>
            <div class="stat-value">{{ $counts['companies'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card tone-green">
            <div class="stat-label">Departemen</div>
            <div class="stat-value">{{ $counts['departments'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card tone-cream">
            <div class="stat-label">Wilker</div>
            <div class="stat-value">{{ $counts['wilker'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card tone-dark">
            <div class="stat-label">Unit Kerja</div>
            <div class="stat-value">{{ $counts['unit_kerja'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Profil Saya</div>
    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            <tr><th style="width:200px">NRK</th><td>{{ Auth::user()->NrkKry }}</td></tr>
            <tr><th>Nama</th><td>{{ Auth::user()->name }}</td></tr>
            <tr><th>Email</th><td>{{ Auth::user()->email }}</td></tr>
            <tr><th>Jabatan</th><td>{{ Auth::user()->department->nama_jbt ?? '-' }}</td></tr>
            <tr><th>Perusahaan</th><td>{{ Auth::user()->company->NamaPrsh ?? '-' }}</td></tr>
            <tr><th>Departemen</th><td>{{ Auth::user()->department->nama_dep ?? '-' }}</td></tr>
            <tr><th>Wilker</th><td>{{ Auth::user()->wilker->name ?? '-' }}</td></tr>
            <tr><th>Unit Kerja</th><td>{{ Auth::user()->unitKerja->name ?? '-' }}</td></tr>
            <tr><th>Status Admin</th><td>{{ Auth::user()->is_admin ? 'Ya' : 'Tidak' }}</td></tr>
        </table>
    </div>
</div>
@endsection
