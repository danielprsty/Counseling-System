<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required|min:5',
        ]);

        $credentials = $request->only('nis', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 🔹 Ambil data user yang sedang login
            $user = Auth::user();

            // 🔹 Simpan data ke session (bisa disesuaikan dengan kolom tabel user)
            Session::put('session', [[
                'id' => $user->id,
                'nis' => $user->nis,
                'nama' => $user->nama ?? $user->name ?? 'User',
                'role' => $user->role ?? 'siswa',
            ]]);

            // 🔹 Arahkan user ke dashboard
            
            if(Session::get('session')[0]['role'] == 'siswa'){
                    return redirect()->route('daftar-konseling.index')->with('success', 'Login berhasil!');
            }else{
                    return redirect()->route('dashboard')->with('success', 'Login berhasil!');
            }
        }

        return back()->withErrors([
            'nis' => 'NIS atau password salah',
        ])->onlyInput('nis');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // 🔹 Hapus session custom dan Laravel session
        Session::forget('session');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
