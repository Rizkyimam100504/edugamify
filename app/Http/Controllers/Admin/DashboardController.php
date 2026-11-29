<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalGuru = User::where('role', 'guru')->count();
    $totalSiswa = User::where('role', 'siswa')->count();
    $totalKelas = Kelas::count();
    $totalKuis = Kuis::count();
    $logs = LogAktivitas::with('user')->latest()->take(10)->get();

    return view('admin.dashboard', compact('totalGuru', 'totalSiswa', 'totalKelas', 'totalKuis', 'logs'));
}
}