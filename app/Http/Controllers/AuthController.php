<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * TAMPIL FORM LOGIN
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * PROSES LOGIN
     */
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // kalau user tidak ada
        if (!$user) {
            return back()->with('error', 'Email atau password salah');
        }

        // cek password
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        // simpan session
        Session::put('login', true);
        Session::put('user', [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ]);

        Session::save();

        return redirect('/dashboard');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}
