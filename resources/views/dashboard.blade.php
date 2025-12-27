@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Greeting --}}
    <div class="mb-4">
        <h3>👋 Selamat datang, <strong>{{ session('user')['name'] }}</strong></h3>
        <p class="text-muted">
            Role: <span class="badge bg-success">{{ session('user')['role'] }}</span>
        </p>
    </div>

    {{-- ADMIN DASHBOARD --}}
    @if(session('user')['role'] === 'admin')
    <div class="row g-4">

        {{-- CARD KEGIATAN --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h1 class="text-primary">📅</h1>
                    <h5 class="card-title mt-2">Kelola Kegiatan</h5>
                    <p class="card-text text-muted">
                        Tambah, edit, dan hapus data kegiatan
                    </p>
                     <h6>Total Kegiatan</h6>
                    <h4 class="fw-bold">{{ $totalKegiatan }}</h4>
                    <a href="/kegiatan" class="btn btn-primary w-100">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        {{-- CARD USER --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h1 class="text-warning">👤</h1>
                    <h5 class="card-title mt-2">Kelola User</h5>
                    <p class="card-text text-muted">
                        Manajemen admin dan user
                    </p>
                    <h6>Total User</h6>
                <h4 class="fw-bold">{{ $totalUser }}</h4>
                    <a href="/user" class="btn btn-warning w-100 text-white">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        {{-- CARD LAPORAN --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h1 class="text-info">📊</h1>
                    <h5 class="card-title mt-2">Laporan</h5>
                    <p class="card-text text-muted">
                        Lihat data laporan dan rekap
                    </p>
                    <h6>Total Pendaftaran</h6>
                <h4 class="fw-bold">{{ $totalPendaftaran }}</h4>
                    <a href="/laporan" class="btn btn-info w-100 text-white">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- USER DASHBOARD --}}
    @else
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h1 class="text-primary">📝</h1>
                    <h5 class="card-title mt-2">Daftar Kegiatan</h5>
                    <p class="card-text text-muted">
                        Lihat dan daftar kegiatan yang tersedia
                    </p>
                    <a href="/daftar-kegiatan" class="btn btn-primary w-100">
                        Lihat Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
