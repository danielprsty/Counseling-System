<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function admin()
    {
        return view('pages.dashboard', ['title' => 'Dashboard Admin']);
    }

    public function guru()
    {
        return view('pages.dashboard', ['title' => 'Dashboard Guru BK']);
    }

    public function siswa()
    {
        return view('pages.dashboard', ['title' => 'Dashboard Siswa']);
    }
}
