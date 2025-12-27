@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Tambah Kegiatan</h4>

            {{-- error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kegiatan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text"
                           name="nama_kegiatan"
                           class="form-control"
                           placeholder="Masukkan nama kegiatan"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           placeholder="Masukkan lokasi kegiatan"
                           required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
