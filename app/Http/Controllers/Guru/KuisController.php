<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\Soal;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KuisController extends Controller
{
    // Form buat kuis
    public function create()
{
    $guru = Auth::user();
    $kelas = $guru->kelasDiampu()->where('status', 'aktif')->get();
    return view('guru.kuis.create', compact('kelas'));
}
    // Simpan kuis
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'judul' => 'required|string|max:200',
            'durasi_menit' => 'required|integer|min:1',
        ]);

        $kuis = new Kuis();
        $kuis->kelas_id = $request->kelas_id;
        $kuis->created_by = Auth::id();
        $kuis->judul = $request->judul;
        $kuis->deskripsi = $request->deskripsi;
        $kuis->durasi_menit = $request->durasi_menit;
       $kuis->waktu_mulai = now();
$kuis->waktu_selesai = now()->addHours(1);
        $kuis->save();

        return redirect()->route('guru.kuis.soal', $kuis->id)->with('success', 'Kuis berhasil dibuat! Sekarang tambahkan soal.');
    }

    // Halaman tambah soal
    public function soal($kuis_id)
    {
        $kuis = Kuis::findOrFail($kuis_id);
        $soals = Soal::where('kuis_id', $kuis_id)->get();
        return view('guru.kuis.soal', compact('kuis', 'soals'));
    }

    // Simpan soal
public function storeSoal(Request $request, $kuis_id)
{
    // Aturan validasi
    $rules = [
        'pertanyaan'    => 'required|string',
        'tipe_soal'     => 'required|in:pilihan_ganda,benar_salah,essay',
        'jawaban_benar' => 'required|string',
        'poin'          => 'required|integer|min:1',
        'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ];
    // Pilihan ganda butuh opsi A–D
    if ($request->tipe_soal === 'pilihan_ganda') {
        $rules['pilihan_a'] = 'required|string';
        $rules['pilihan_b'] = 'required|string';
        $rules['pilihan_c'] = 'required|string';
        $rules['pilihan_d'] = 'required|string';
    }
  
    $request->validate($rules);

    // Bangun data soal
    $data = [
        'kuis_id'       => $kuis_id,
        'pertanyaan'    => $request->pertanyaan,
        'tipe_soal'     => $request->tipe_soal,
        'pilihan_a'     => $request->pilihan_a,
        'pilihan_b'     => $request->pilihan_b,
        'pilihan_c'     => $request->pilihan_c,
        'pilihan_d'     => $request->pilihan_d,
        'jawaban_benar' => $request->jawaban_benar,
        'poin'          => $request->poin,
    ];

   // Upload gambar jika ada
if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
    $file = $request->file('gambar');
    $fileName = time() . '_' . $file->getClientOriginalName();
    $destinationPath = public_path('storage/soal-images');
    $file->move($destinationPath, $fileName);
    $data['gambar'] = 'soal-images/' . $fileName;
}
    // Simpan soal
    Soal::create($data);
if ($request->has('iframe')) {
        return redirect()->route('guru.success')->with('success', 'Soal berhasil diunggah!');
    }

    return redirect()->route('guru.kuis.index')->with('success', 'Soal berhasil diunggah!');
}
    public function index()
{
    $guruId = Auth::id();
    $kuis = Kuis::where('created_by', $guruId)->with('kelas')->latest()->get();
    return view('guru.kuis.index', compact('kuis'));
}
}