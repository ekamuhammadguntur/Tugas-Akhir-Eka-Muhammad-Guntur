<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KegiatanController extends Controller
{
   
    public function index()
    {
        $kegiatan = DB::table('kegiatan')->get();
        return view('kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
        ]);

        DB::table('kegiatan')->insert([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
        ]);

        return redirect('/kegiatan')->with('success', 'Kegiatan berhasil ditambahkan');
    }

    /**
     * Form edit kegiatan (admin)
     */
    public function edit($id)
    {
        $kegiatan = DB::table('kegiatan')->where('id', $id)->first();
        return view('kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update kegiatan
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
        ]);

        DB::table('kegiatan')->where('id', $id)->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
        ]);

        return redirect('/kegiatan')->with('success', 'Kegiatan berhasil diupdate');
    }

    /**
     * Hapus kegiatan
     */
    public function destroy($id)
    {
        DB::table('kegiatan')->where('id', $id)->delete();
        return back()->with('success', 'Kegiatan berhasil dihapus');
    }
}
