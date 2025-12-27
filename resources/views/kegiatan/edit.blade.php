@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Edit Kegiatan</h4>

            <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text"
                           name="nama_kegiatan"
                           class="form-control"
                           value="{{ $kegiatan->nama_kegiatan }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ $kegiatan->tanggal }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ $kegiatan->lokasi }}"
                           required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
