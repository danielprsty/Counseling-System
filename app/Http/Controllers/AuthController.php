<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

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

            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect()->route('dashboard.admin');
            } elseif ($role === 'guru_bk') {
                return redirect()->route('dashboard.guru');
            } else {
                return redirect()->route('dashboard.siswa');
            }
        }

        return back()->withErrors(['nis' => 'NIS atau password salah'])->onlyInput('nis');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
