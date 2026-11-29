<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\AbsensiSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // Halaman check-in siswa (buka dari link)
    public function checkin($token)
{
    $absensi = Absensi::where('token_absensi', $token)
        ->where('status', 'dibuka')
        ->firstOrFail();

    $siswa = Auth::user();

    // Pastikan siswa bergabung ke kelas yang sama
    $terdaftar = $siswa->kelasDiikuti()->where('kelas_id', $absensi->kelas_id)->exists();

    if (!$terdaftar) {
        return redirect()->route('siswa.dashboard')
            ->with('error', 'Anda belum bergabung ke kelas ini. Silakan gabung terlebih dahulu.');
    }

    $sudahCheckin = AbsensiSiswa::where('absensi_id', $absensi->id)
        ->where('siswa_id', $siswa->id)
        ->exists();

    return view('siswa.absensi.checkin', compact('absensi', 'sudahCheckin'));
}

    // Proses check-in
public function storeCheckin(Request $request, $token)
{
    $absensi = Absensi::where('token_absensi', $token)
        ->where('status', 'dibuka')
        ->first();

    if (!$absensi) {
        return back()->with('error', 'Token absensi tidak valid atau sudah ditutup.');
    }

    // Cek apakah sudah check-in
    $sudahCheckin = AbsensiSiswa::where('absensi_id', $absensi->id)
        ->where('siswa_id', Auth::id())
        ->exists();

    if ($sudahCheckin) {
        return back()->with('error', 'Anda sudah melakukan check-in.');
    }

    AbsensiSiswa::create([
        'absensi_id' => $absensi->id,
        'siswa_id' => Auth::id(),
        'status' => 'hadir',
        'latitude' => $request->latitude ?? null,
        'longitude' => $request->longitude ?? null,
        'waktu_absensi' => now(),
    ]);

    return redirect()->route('siswa.dashboard')
        ->with('success', 'Check-in berhasil! Anda tercatat hadir.');
}
}