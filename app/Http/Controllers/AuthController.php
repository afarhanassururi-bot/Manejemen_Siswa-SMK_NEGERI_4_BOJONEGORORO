<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // Memeriksa username dan password
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (
            $request->username == 'admin' &&
            $request->password == 'admin123'
        ) {
            session(['login' => true]);

            return redirect()->route('siswa.index');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // Logout
    public function logout()
    {
        session()->forget('login');

        return redirect()->route('login');
    }
}
