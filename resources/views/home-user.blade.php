@extends('layouts.app')
@section('title', 'Dashboard')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
@endphp

@section('content')
<div class="welcome-banner mb-4">
    <div class="welcome-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
    <div class="welcome-text">
        <div class="welcome-greeting">{{ $greeting }},</div>
        <h4 class="welcome-name">{{ Auth::user()->name }}</h4>
        <div class="welcome-meta">
            <span><i class="bi bi-person-badge"></i> {{ Auth::user()->NrkKry }}</span>
            @if(Auth::user()->department->nama_jbt ?? null)
                <span><i class="bi bi-briefcase"></i> {{ Auth::user()->department->nama_jbt }}</span>
            @endif
            @if(Auth::user()->company)
                <span><i class="bi bi-building"></i> {{ Auth::user()->company->NamaPrsh }}</span>
            @endif
        </div>
    </div>
</div>

@include('partials.app-access-grid')
@endsection
