<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
public function show($id)
{
    $kelas = Kelas::with(['materi', 'guru', 'kuis', 'tugas'])->findOrFail($id);
    return view('siswa.kelas.show', compact('kelas'));   
}
public function leaderboard($id)
{
    $kelas = Kelas::findOrFail($id);
    
    $leaderboard = JawabanSiswa::whereIn('kuis_id', $kelas->kuis()->pluck('id'))
        ->selectRaw('siswa_id, SUM(poin_diperoleh) as total_poin')
        ->groupBy('siswa_id')
        ->orderByDesc('total_poin')
        ->with('siswa')
        ->take(10)
        ->get();
    
    return view('siswa.kelas.leaderboard', compact('kelas', 'leaderboard'));
}
}
