<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // tampil data user
    public function index()
    {
        $users = DB::table('users')->get();
        return view('user.index', compact('users'));
    }

    // form tambah
    public function create()
    {
        return view('user.create');
    }

    // simpan user
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:4',
        'role' => 'required'
    ]);

    DB::table('users')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => (string) $request->role, // 🔥 PAKSA STRING
    ]);

    return redirect('/user')->with('success', 'User berhasil ditambahkan');
}

    // form edit
    public function edit($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        return view('user.edit', compact('user'));
    }

    // update user
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:users,email,$id",
            'password' => 'nullable|min:4',
            'role' => 'required'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect('/user')->with('success', 'User berhasil diupdate');
    }

    // hapus
    public function destroy($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return back()->with('success', 'User berhasil dihapus');
    }
}
