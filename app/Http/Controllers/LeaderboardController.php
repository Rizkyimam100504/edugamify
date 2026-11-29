<?php

namespace App\Http\Controllers;
use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\JawabanSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
 public function show($kelas_id)
{
    $kelas = Kelas::findOrFail($kelas_id);

    // Hitung total poin per siswa di kelas ini
    $leaderboard = JawabanSiswa::join('users', 'jawaban_siswas.siswa_id', '=', 'users.id')
        ->whereIn('jawaban_siswas.kuis_id', function($query) use ($kelas_id) {
            $query->select('id')
                ->from('kuis')
                ->where('kelas_id', $kelas_id);
        })
        ->select(
            'users.id',
            'users.name',
            DB::raw('SUM(jawaban_siswas.poin_diperoleh) as total_poin'),
            DB::raw('COUNT(DISTINCT jawaban_siswas.kuis_id) as total_kuis')
        )
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_poin')
        ->take(10)
        ->get();

    // Ambil data achievement untuk siswa yang sedang login
    $siswa = Auth::user();
    $achievements = $siswa->achievements()->get();
    $allAchievements = Achievement::all();
    $belumDiperoleh = $allAchievements->whereNotIn('id', $achievements->pluck('id'));

    return view('leaderboard.show', compact('kelas', 'leaderboard', 'achievements', 'belumDiperoleh', 'siswa'));
}
}