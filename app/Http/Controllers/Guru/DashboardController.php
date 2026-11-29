<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Kuis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guruId = Auth::id();
        
        // Kelas yang diampu
        $kelasDiampu = Kelas::where('guru_id', $guruId)->get();

        // Hitung total siswa yang terdaftar di kelas yang diampu guru ini
        $totalSiswa = User::whereHas('kelasDiikuti', function($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->where('role', 'siswa')->count();

        // Hitung total materi yang diupload oleh guru ini
        $totalMateri = Materi::where('created_by', $guruId)->count();

        // Hitung total kuis yang dibuat oleh guru ini
        $totalKuis = Kuis::where('created_by', $guruId)->count();

        // Materi terbaru (5 terakhir)
        $materiTerbaru = Materi::where('created_by', $guruId)
            ->with('kelas')
            ->latest()
            ->take(5)
            ->get();

        return view('guru.dashboard', compact(
            'kelasDiampu',
            'totalSiswa',
            'totalMateri',
            'totalKuis',
            'materiTerbaru'
        ));
    }
    public function siswaKelas($id)
{
    $kelas = Kelas::with(['siswa' => function($query) {
        $query->orderBy('siswa_kelas.bergabung_pada', 'asc');
    }])->findOrFail($id);

    // Pastikan guru yang login adalah pengampu kelas ini
    if ($kelas->guru_id !== Auth::id()) {
        abort(403, 'Anda tidak memiliki akses ke kelas ini.');
    }

    return view('guru.kelas.siswa', compact('kelas'));
}
}