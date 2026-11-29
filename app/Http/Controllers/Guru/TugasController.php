<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kelas;
use App\Models\JawabanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    // Form buat tugas
    public function create()
{
    $guru = Auth::user();
    $kelas = $guru->kelasDiampu()->where('status', 'aktif')->get();
    return view('guru.tugas.create', compact('kelas'));
}
    // Simpan tugas  
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'poin_max' => 'required|integer|min:1',
        ]);

        $tugas = new Tugas();
        $tugas->kelas_id = $request->kelas_id;
        $tugas->created_by = Auth::id();
        $tugas->judul = $request->judul;
        $tugas->deskripsi = $request->deskripsi;
        $tugas->deadline = $request->deadline;
        $tugas->poin_max = $request->poin_max;

        if ($request->hasFile('file')) {
            $tugas->file_path = $request->file('file')->store('tugas', 'public');
        }

        $tugas->save();

        if ($request->has('iframe')) {
        return redirect()->route('guru.success')->with('success', 'Tugas berhasil dibuat!');
    }

    return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dibuat!');
}

    // Lihat daftar tugas guru
  public function index()
{
    $guruId = Auth::id();
    $tugas = Tugas::where('created_by', $guruId)
        ->withCount('jawabanTugas')
        ->with('kelas')
        ->latest()
        ->get();
    return view('guru.tugas.index', compact('tugas'));
}
public function show($id)
{
    $tugas = Tugas::with(['jawabanTugas.siswa', 'kelas'])->findOrFail($id);
    return view('guru.tugas.show', compact('tugas'));
}
public function updateNilai(Request $request, $jawaban_id)
{
    $request->validate([
        'nilai' => 'required|integer|min:0',
    ]);

    $jawaban = JawabanTugas::findOrFail($jawaban_id);
    $jawaban->nilai = $request->nilai;
    $jawaban->save();

    return back()->with('success', 'Nilai berhasil disimpan!');
}
}