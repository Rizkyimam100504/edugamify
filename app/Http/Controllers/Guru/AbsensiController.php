<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AbsensiController extends Controller
{
    public function create()
{
    $guru = Auth::user();
    $kelas = $guru->kelasDiampu()->where('status', 'aktif')->get();
    return view('guru.absensi.create', compact('kelas'));
}
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'jam_mulai' => 'required|date',
            'jam_selesai' => 'required|date|after:jam_mulai',
        ]);

        $absensi = new Absensi();
        $absensi->kelas_id = $request->kelas_id;
        $absensi->created_by = Auth::id();
        $absensi->token_absensi = Str::random(32);
        $absensi->tanggal_absensi = now()->format('Y-m-d');
        $absensi->jam_mulai = $request->jam_mulai;
        $absensi->jam_selesai = $request->jam_selesai;
        $absensi->save();

        $link = route('siswa.absensi.checkin', $absensi->token_absensi);

        return redirect()->route('guru.absensi.show', $absensi->id)
            ->with('success', 'Absensi berhasil dibuat! Link: ' . $link);
    }

    public function show($id)
    {
       $absensi = Absensi::with(['kelas.siswa', 'absensiSiswa'])->findOrFail($id);
$absensi->isDibuka(); // otomatis update jika sudah lewat
        return view('guru.absensi.show', compact('absensi'));
    }
    public function tutup($id)
{
    $absensi = Absensi::findOrFail($id);
    $absensi->update(['status' => 'ditutup']);
    return back()->with('success', 'Absensi berhasil ditutup.');
}
public function index()
{
    $guruId = Auth::id();
    $absensis = Absensi::where('created_by', $guruId)
        ->with('kelas')
        ->latest()
        ->get();

    // Perbarui status absensi yang sudah lewat waktu
    foreach ($absensis as $absensi) {
        $absensi->isDibuka(); // Method ini akan otomatis mengubah status jika sudah lewat jam_selesai
    }

    return view('guru.absensi.index', compact('absensis'));
}
}