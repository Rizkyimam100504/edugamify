<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Achievement;

class DashboardController extends Controller
{
 public function index()
{
    $siswa = Auth::user();
    $totalPoin = $siswa->jawabanKuis()->sum('poin_diperoleh');
    $kelasDiikuti = $siswa->kelasDiikuti()->with('guru')->get();
    $achievements = $siswa->achievements()->get();
    $allAchievements = Achievement::all();

    return view('siswa.dashboard', compact('totalPoin', 'kelasDiikuti', 'achievements', 'allAchievements'));
}
}