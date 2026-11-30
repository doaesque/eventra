@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}</h3>
    <p class="text-muted">Ringkasan data pengelolaan kegiatan kampus.</p>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Kegiatan</h6>
                <h2 class="fw-bold mb-2">{{ $totalEvents }}</h2>
                <a href="{{ route('events.index') }}" class="small text-decoration-none">Kelola Kegiatan &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Panitia</h6>
                <h2 class="fw-bold mb-2">{{ $totalCommittees }}</h2>
                <a href="{{ route('committees.index') }}" class="small text-decoration-none">Kelola Panitia &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Peserta</h6>
                <h2 class="fw-bold mb-2">{{ $totalParticipants }}</h2>
                <a href="{{ route('participants.index') }}" class="small text-decoration-none">Kelola Peserta &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Pendaftaran</h6>
                <h2 class="fw-bold mb-2">{{ $totalRegistrations }}</h2>
                <a href="{{ route('registrations.index') }}" class="small text-decoration-none">Kelola Pendaftaran &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
