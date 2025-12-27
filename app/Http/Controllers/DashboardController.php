<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalKegiatan'   => DB::table('kegiatan')->count(),
            'totalUser'       => DB::table('users')->count(),
            'totalPendaftaran'=> DB::table('pendaftaran')->count(),
        ]);
    }
}
