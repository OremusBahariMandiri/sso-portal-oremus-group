@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@include('partials.app-access-grid')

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
