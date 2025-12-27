@extends('layouts.app')

@section('content')
<h2>Laporan Pendaftaran Kegiatan</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama User</th>
            <th>Email</th>
            <th>Nama Kegiatan</th>
            <th>Tanggal Kegiatan</th>
            <th>Lokasi</th>
            <th>Tanggal Daftar</th>
        </tr>
    </thead>
    <tbody>
    @foreach($laporan as $l)
    <tr>
        <td>{{ $l->nama_user }}</td>
        <td>{{ $l->email_user }}</td>
        <td>{{ $l->nama_kegiatan }}</td>
        <td>{{ $l->tanggal_kegiatan }}</td>
        <td>{{ $l->lokasi }}</td>
        <td>{{ $l->tanggal_daftar }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endsection
