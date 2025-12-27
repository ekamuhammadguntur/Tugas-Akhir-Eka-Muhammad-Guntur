<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{

    public function index()
    {
 
        $kegiatan = DB::table('kegiatan')->get();

        return view('pendaftaran.index', compact('kegiatan'));
    }

   
    public function store($id)
    {
        $user_id = session('user')['id'];


        $cek = DB::table('pendaftaran')
            ->where('user_id', $user_id)
            ->where('kegiatan_id', $id)
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah mendaftar kegiatan ini');
        }

        DB::table('pendaftaran')->insert([
            'user_id' => $user_id,
            'kegiatan_id' => $id,
            'created_at' => now(), 
        ]);

        return back()->with('success', 'Berhasil daftar kegiatan');
    }
}
