@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="row mb-3">
        <div class="col">
            <h4 class="fw-bold">Daftar Kegiatan</h4>
            <p class="text-muted">Silakan pilih kegiatan yang ingin diikuti</p>
        </div>
    </div>

    {{-- alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kegiatan as $item)
                            <tr>
                                <td>{{ $item->nama_kegiatan }}</td>
                                <td>{{ $item->tanggal }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td class="text-center">
    @if (session('user')['role'] === 'user')
        <form action="/daftar/{{ $item->id }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">
                Daftar
            </button>
        </form>
    @else
        <span class="badge bg-secondary">Admin</span>
    @endif
    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada kegiatan tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
