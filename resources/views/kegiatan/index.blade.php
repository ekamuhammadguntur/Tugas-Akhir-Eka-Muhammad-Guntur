@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Manajemen Kegiatan</h3>
            <small class="text-muted">Kelola data kegiatan</small>
        </div>

        <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kegiatan
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($kegiatan as $k)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $k->nama_kegiatan }}</td>
                            <td>{{ $k->tanggal }}</td>
                            <td>{{ $k->lokasi }}</td>
                            <td class="text-center">

                                <a href="{{ route('kegiatan.edit', $k->id) }}"
                                   class="btn btn-warning btn-sm me-1">
                                    Edit
                                </a>

                                <form action="{{ route('kegiatan.destroy', $k->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada kegiatan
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
