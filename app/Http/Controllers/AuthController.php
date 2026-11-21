<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('pages.login');
    }

    public function verif(Request $request) 
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            if(Auth::user()->is_aktif) {
                return redirect()->route('dashboard')->with('success', 'Selamat datang kembali');
                } else {
                    Auth::logout();
                    return back()->with('warning', 'Akun anda tidak aktif');
            }
        } else {
            return back()->with('warning', 'Username atau password salah')->withInput();
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil keluar');
    }
}
