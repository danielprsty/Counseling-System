<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\DataKonseling;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        

        $totalSiswa = Siswa::count();
        $totalKonseling = DataKonseling::count();
        $totalWaiting = DataKonseling::where('status_layanan', 0)->count();
        $totalDone = DataKonseling::where('status_layanan', 1)->count();
 


        // 🔹 Kamu bisa kirim data user dan rolenya ke view
        return view('pages.dashboard', [
            'total_siswa' => $totalSiswa,
            'total_konseling' => $totalKonseling,
            'total_waiting' => $totalWaiting,
            'total_done' => $totalDone,
            'title' => 'Dashboard',
            'user' => $user,
            'role' => $user->role
        ]);
    }
}
