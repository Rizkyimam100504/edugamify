<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
public function create()
{
    $guru = Auth::user();
    $kelas = $guru->kelasDiampu()->where('status', 'aktif')->get();
    return view('guru.materi.create', compact('kelas'));
}
    // Simpan materi
    public function store(Request $request)
    {
      $rules = [
    'kelas_id' => 'required|exists:kelas,id',
    'judul' => 'required|string|max:200',
    'tipe_file' => 'required|in:pdf,image,doc,video,link',
    'deskripsi' => 'nullable|string',
];

if ($request->tipe_file === 'link') {
    $rules['link_url'] = 'required|url';
} else {
    $rules['file'] = 'required|file|max:10240';
}

$request->validate($rules);

        $materi = new Materi();
        $materi->kelas_id = $request->kelas_id;
        $materi->created_by = Auth::id();
        $materi->judul = $request->judul;
        $materi->deskripsi = $request->deskripsi;
        $materi->tipe_file = $request->tipe_file;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materi', 'public');
            $materi->file_path = $path;
        } elseif ($request->tipe_file === 'link') {
            $materi->file_path = $request->link_url;
        }

        $materi->save();

       if ($request->has('iframe')) {
        return redirect()->route('guru.success')->with('success', 'Materi berhasil diunggah!');
    }

    return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diunggah!');
}
    public function index()
{
    $guruId = Auth::id();
    $materi = Materi::where('created_by', $guruId)->with('kelas')->latest()->get();
    return view('guru.materi.index', compact('materi'));
}
}