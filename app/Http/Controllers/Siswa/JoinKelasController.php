<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JoinKelasController extends Controller
{
    // Form gabung kelas
    public function create()
    {
        return view('siswa.join');
    }

    // Proses gabung kelas
    public function store(Request $request)
    {
        $request->validate([
            'kode_kelas' => 'required|string|max:10',
        ]);

        $kode = strtoupper($request->kode_kelas);
        $kelas = Kelas::where('kode_kelas', $kode)->where('status', 'aktif')->first();

        if (!$kelas) {
            return back()->with('error', 'Kode kelas tidak ditemukan atau sudah tidak aktif.');
        }

        $siswa = Auth::user();

        // Cek apakah sudah terdaftar
        if ($siswa->kelasDiikuti()->where('kelas_id', $kelas->id)->exists()) {
            return back()->with('error', 'Anda sudah tergabung di kelas ini.');
        }

        // Tambahkan siswa ke kelas
        $siswa->kelasDiikuti()->attach($kelas->id);

        return redirect()->route('siswa.dashboard')->with('success', 'Berhasil bergabung ke kelas: ' . $kelas->nama_kelas);
    }
}