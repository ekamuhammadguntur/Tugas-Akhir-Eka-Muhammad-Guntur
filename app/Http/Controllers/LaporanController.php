<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = DB::table('pendaftaran')
            ->join('users', 'users.id', '=', 'pendaftaran.user_id')
            ->join('kegiatan', 'kegiatan.id', '=', 'pendaftaran.kegiatan_id')
            ->select(
                'users.name as nama_user',
                'users.email as email_user',
                'kegiatan.nama_kegiatan',
                'kegiatan.tanggal as tanggal_kegiatan',
                'kegiatan.lokasi',
                'pendaftaran.created_at as tanggal_daftar' 
            )
            ->orderBy('pendaftaran.created_at', 'desc') 
            ->get();

        return view('laporan.index', compact('laporan'));
    }
}
