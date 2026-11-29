<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\Soal;
use App\Models\JawabanSiswa;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KuisController extends Controller
{
    // Halaman pengerjaan kuis
  public function show($id)
{
    $siswaId = Auth::id();
    $kuis = Kuis::with('soal')->findOrFail($id);

    // Cek apakah siswa sudah mengerjakan kuis ini
    $sudahDikerjakan = JawabanSiswa::where('siswa_id', $siswaId)
        ->where('kuis_id', $kuis->id)
        ->exists();

    if ($sudahDikerjakan) {
        return redirect()->route('siswa.dashboard')
            ->with('error', 'Anda sudah mengerjakan kuis ini. Tidak dapat mengakses kembali.');
    }

    return view('siswa.kuis.show', compact('kuis'));
}

    // Proses submit kuis
    public function submit(Request $request, $id)
    {
        $kuis = Kuis::with('soal')->findOrFail($id);
        $siswaId = Auth::id();
        $totalPoin = 0;
        $totalBenar = 0;
        $totalSoal = $kuis->soal->count();

        foreach ($kuis->soal as $soal) {
            $jawabanSiswa = $request->input('jawaban_' . $soal->id, '');
            $isBenar = false;
            $poin = 0;

            // Cek jawaban
            if (strtolower(trim($jawabanSiswa)) === strtolower(trim($soal->jawaban_benar))) {
                $isBenar = true;
                $poin = $soal->poin;
                $totalBenar++;
            }

            $totalPoin += $poin;

            // Simpan jawaban
            JawabanSiswa::create([
                'siswa_id' => $siswaId,
                'kuis_id' => $kuis->id,
                'soal_id' => $soal->id,
                'jawaban' => $jawabanSiswa,
                'nilai' => $this->konversiNilai($poin, $soal->poin),
                'poin_diperoleh' => $poin,
                'submitted_at' => now(),
            ]);
        }

        // Hitung nilai akhir
        $persentase = $totalSoal > 0 ? ($totalBenar / $totalSoal) * 100 : 0;
        $nilaiAkhir = $this->hitungNilaiAkhir($persentase);

        // Cek achievement
        $this->cekAchievement($siswaId, $kuis, $persentase);

        return redirect()->route('siswa.kuis.hasil', $kuis->id)
            ->with('success', 'Kuis berhasil dikumpulkan!');
    }

    // Halaman hasil kuis
    public function hasil($id)
    {
        $kuis = Kuis::with('soal')->findOrFail($id);
        $siswaId = Auth::id();

        $jawaban = JawabanSiswa::where('siswa_id', $siswaId)
            ->where('kuis_id', $id)
            ->with('soal')
            ->get();

        if ($jawaban->isEmpty()) {
            return redirect()->route('siswa.kuis.show', $id);
        }

        $totalPoin = $jawaban->sum('poin_diperoleh');
        $totalSoal = $kuis->soal->count();
        $totalBenar = $jawaban->where('poin_diperoleh', '>', 0)->count();

        return view('siswa.kuis.hasil', compact('kuis', 'jawaban', 'totalPoin', 'totalBenar', 'totalSoal'));
    }

    // Helper: Konversi poin per soal ke nilai kualitatif
    private function konversiNilai($poinDiperoleh, $poinMax)
    {
        if ($poinMax == 0) return 'kurang';
        $persentase = ($poinDiperoleh / $poinMax) * 100;
        if ($persentase >= 90) return 'memuaskan';
        if ($persentase >= 75) return 'bagus';
        if ($persentase >= 60) return 'cukup';
        return 'kurang';
    }

    // Helper: Hitung nilai akhir
    private function hitungNilaiAkhir($persentase)
    {
        if ($persentase >= 90) return 'memuaskan';
        if ($persentase >= 75) return 'bagus';
        if ($persentase >= 60) return 'cukup';
        return 'kurang';
    }

    // Helper: Cek dan berikan achievement
    private function cekAchievement($siswaId, $kuis, $persentase)
{
    // ============ 1. EXCELLENT STUDENT (Nilai sempurna) ============
    if ($persentase == 100) {
        $achievement = Achievement::where('nama', 'Excellent Student')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 2. SI CEPAT (Selesai < 10 menit) ============
    $waktuSelesai = JawabanSiswa::where('siswa_id', $siswaId)
        ->where('kuis_id', $kuis->id)
        ->max('submitted_at');
    $waktuMulai = Kuis::find($kuis->id)->waktu_mulai;
    if ($waktuSelesai && $waktuMulai) {
        $durasiMenit = \Carbon\Carbon::parse($waktuMulai)->diffInMinutes(\Carbon\Carbon::parse($waktuSelesai));
        if ($durasiMenit < 10) {
            $achievement = Achievement::where('nama', 'Si Cepat')->first();
            if ($achievement) {
                $this->berikanAchievement($siswaId, $achievement->id);
            }
        }
    }

    // ============ 3. RAJIN (Kuis pertama) ============
    $totalKuis = JawabanSiswa::where('siswa_id', $siswaId)
        ->distinct('kuis_id')
        ->count('kuis_id');
    if ($totalKuis == 1) {
        $achievement = Achievement::where('nama', 'Rajin')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 4. AKTIF (10 kuis selesai) ============
    if ($totalKuis >= 10) {
        $achievement = Achievement::where('nama', 'Aktif')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 5. PEMBACA SETIA (Mengunduh 5 materi) ============
    // Trigger ini seharusnya ada di materi, bukan di kuis
    // Kita letakkan di sini dulu sebagai pengecekan global
    if ($totalKuis >= 2) {
        $achievement = Achievement::where('nama', 'Pembaca Setia')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 6. PENJELAJAH KELAS (Bergabung ke 3 kelas) ============
  $totalKelas = \DB::table('siswa_kelas')->where('siswa_id', $siswaId)->count();
    if ($totalKelas >= 3) {
        $achievement = Achievement::where('nama', 'Penjelajah Kelas')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 7. BINTANG TUGAS (Mengumpulkan 5 tugas tepat waktu) ============
    $totalTugasTepatWaktu = \App\Models\JawabanTugas::where('siswa_id', $siswaId)
        ->where('status', 'terkumpul')
        ->count();
    if ($totalTugasTepatWaktu >= 5) {
        $achievement = Achievement::where('nama', 'Bintang Tugas')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 8. MASTER KUIS (Nilai sempurna di 5 kuis) ============
    $kuisSempurna = JawabanSiswa::where('siswa_id', $siswaId)
        ->select('kuis_id', \DB::raw('SUM(poin_diperoleh) as total_poin'))
        ->groupBy('kuis_id')
        ->having('total_poin', '>=', 100)
        ->count();
    if ($kuisSempurna >= 5) {
        $achievement = Achievement::where('nama', 'Master Kuis')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }

    // ============ 9. PENJAGA KEHADIRAN (Check-in absensi 10 kali) ============
    $totalAbsensi = \App\Models\AbsensiSiswa::where('siswa_id', $siswaId)
        ->where('status', 'hadir')
        ->count();
    if ($totalAbsensi >= 10) {
        $achievement = Achievement::where('nama', 'Penjaga Kehadiran')->first();
        if ($achievement) {
            $this->berikanAchievement($siswaId, $achievement->id);
        }
    }
}

    // Helper: Berikan achievement ke siswa
    private function berikanAchievement($siswaId, $achievementId)
    {
        $exists = \DB::table('siswa_achievements')
            ->where('siswa_id', $siswaId)
            ->where('achievement_id', $achievementId)
            ->exists();

        if (!$exists) {
            \DB::table('siswa_achievements')->insert([
                'siswa_id' => $siswaId,
                'achievement_id' => $achievementId,
                'diperoleh_pada' => now(),
            ]);
        }
    }
}