<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\JawabanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    // Halaman form kumpulkan tugas
    public function show($id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('siswa.tugas.show', compact('tugas'));
    }

    // Proses kumpulkan tugas
    public function store(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'file_jawaban' => 'required|file|max:10240',
        ]);

        // Cek deadline
        if (now()->greaterThan($tugas->deadline)) {
            return back()->with('error', 'Tugas sudah melewati batas waktu.');
        }

        $path = $request->file('file_jawaban')->store('jawaban_tugas', 'public');

        JawabanTugas::create([
            'tugas_id' => $tugas->id,
            'siswa_id' => Auth::id(),
            'file_path' => $path,
            'submitted_at' => now(),
        ]);

        return redirect()->route('siswa.kelas.show', $tugas->kelas_id)
            ->with('success', 'Tugas berhasil dikumpulkan!');
    }
}