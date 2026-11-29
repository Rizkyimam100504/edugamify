<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Redirect root ke login
Route::get('/', function () {
    return redirect('/login');
});

// Rute dashboard umum (setelah register/login)
Route::get('/dashboard', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect('/admin/dashboard');
        if ($role === 'guru') return redirect('/guru/dashboard');
        if ($role === 'siswa') return redirect('/siswa/dashboard');
    }
    return redirect('/login');
})->middleware('auth')->name('dashboard');

// Auth Routes (Breeze)
require __DIR__.'/auth.php';
// Absensi Routes (bisa diakses semua user yang sudah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/absensi/{token}', [App\Http\Controllers\Siswa\AbsensiController::class, 'checkin'])->name('siswa.absensi.checkin');
    Route::post('/absensi/{token}/store', [App\Http\Controllers\Siswa\AbsensiController::class, 'storeCheckin'])->name('siswa.absensi.store');
});

// Routes umum untuk semua role yang sudah login
Route::middleware(['auth'])->group(function () {
    // Leaderboard (bisa diakses Guru & Siswa)
    Route::get('/kelas/{kelas_id}/leaderboard', [App\Http\Controllers\LeaderboardController::class, 'show'])->name('kelas.leaderboard');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
   Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/guru', [App\Http\Controllers\Admin\UserController::class, 'guru'])->name('admin.guru');
    Route::get('/admin/siswa', [App\Http\Controllers\Admin\UserController::class, 'siswa'])->name('admin.siswa');
    Route::get('/admin/kelas/create', [App\Http\Controllers\Admin\UserController::class, 'createKelas'])->name('admin.kelas.create');
    Route::post('/admin/kelas/store', [App\Http\Controllers\Admin\UserController::class, 'storeKelas'])->name('admin.kelas.store');
    Route::post('/admin/guru/store', [App\Http\Controllers\Admin\UserController::class, 'storeGuru'])->name('admin.guru.store');
    Route::post('/admin/siswa/store', [App\Http\Controllers\Admin\UserController::class, 'storeSiswa'])->name('admin.siswa.store');
    Route::delete('/admin/kelas/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroyKelas'])->name('admin.kelas.destroy');
    Route::get('/admin/kelas', [App\Http\Controllers\Admin\UserController::class, 'kelas'])->name('admin.kelas.index');
    Route::get('/admin/guru/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'editGuru'])->name('admin.guru.edit');
    Route::put('/admin/guru/{id}', [App\Http\Controllers\Admin\UserController::class, 'updateGuru'])->name('admin.guru.update');
    Route::delete('/admin/guru/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroyGuru'])->name('admin.guru.destroy');
    Route::get('/admin/siswa/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'editSiswa'])->name('admin.siswa.edit');
    Route::put('/admin/siswa/{id}', [App\Http\Controllers\Admin\UserController::class, 'updateSiswa'])->name('admin.siswa.update');
    Route::delete('/admin/siswa/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroySiswa'])->name('admin.siswa.destroy');
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/guru/tugas/create', [App\Http\Controllers\Guru\TugasController::class, 'create'])->name('guru.tugas.create');
    Route::get('/guru/dashboard', [App\Http\Controllers\Guru\DashboardController::class, 'index'])->name('guru.dashboard');
    Route::get('/guru/materi/create', [App\Http\Controllers\Guru\MateriController::class, 'create'])->name('guru.materi.create');
    Route::post('/guru/materi/store', [App\Http\Controllers\Guru\MateriController::class, 'store'])->name('guru.materi.store');
    Route::get('/guru/tugas/{id}', [App\Http\Controllers\Guru\TugasController::class, 'show'])->name('guru.tugas.show');
    Route::post('/guru/tugas/nilai/{jawaban_id}', [App\Http\Controllers\Guru\TugasController::class, 'updateNilai'])->name('guru.tugas.nilai');
    Route::get('/guru/materi', [App\Http\Controllers\Guru\MateriController::class, 'index'])->name('guru.materi.index');
    Route::get('/guru/kuis', [App\Http\Controllers\Guru\KuisController::class, 'index'])->name('guru.kuis.index');
    // Kuis Routes
    Route::get('/guru/kuis/create', [App\Http\Controllers\Guru\KuisController::class, 'create'])->name('guru.kuis.create');
    Route::post('/guru/kuis/store', [App\Http\Controllers\Guru\KuisController::class, 'store'])->name('guru.kuis.store');
    Route::get('/guru/kuis/{kuis_id}/soal', [App\Http\Controllers\Guru\KuisController::class, 'soal'])->name('guru.kuis.soal');
    Route::post('/guru/kuis/{kuis_id}/soal/store', [App\Http\Controllers\Guru\KuisController::class, 'storeSoal'])->name('guru.kuis.soal.store');
    // Tugas Routes
Route::get('/guru/tugas', [App\Http\Controllers\Guru\TugasController::class, 'index'])->name('guru.tugas.index');
Route::get('/guru/tugas/create', [App\Http\Controllers\Guru\TugasController::class, 'create'])->name('guru.tugas.create');
Route::post('/guru/tugas/store', [App\Http\Controllers\Guru\TugasController::class, 'store'])->name('guru.tugas.store');
Route::get('/guru/tugas/{id}', [App\Http\Controllers\Guru\TugasController::class, 'show'])->name('guru.tugas.show');
Route::post('/guru/tugas/nilai/{jawaban_id}', [App\Http\Controllers\Guru\TugasController::class, 'updateNilai'])->name('guru.tugas.nilai');
// Absensi Routes
Route::get('/guru/absensi/create', [App\Http\Controllers\Guru\AbsensiController::class, 'create'])->name('guru.absensi.create');
Route::post('/guru/absensi/store', [App\Http\Controllers\Guru\AbsensiController::class, 'store'])->name('guru.absensi.store');
Route::get('/guru/absensi/{id}', [App\Http\Controllers\Guru\AbsensiController::class, 'show'])->name('guru.absensi.show');
Route::get('/guru/absensi', [App\Http\Controllers\Guru\AbsensiController::class, 'index'])->name('guru.absensi.index');
Route::post('/guru/absensi/{id}/tutup', [App\Http\Controllers\Guru\AbsensiController::class, 'tutup'])->name('guru.absensi.tutup');
// Daftar Siswa per Kelas
Route::get('/guru/kelas/{id}/siswa', [App\Http\Controllers\Guru\DashboardController::class, 'siswaKelas'])->name('guru.kelas.siswa');
Route::get('/guru/success', function () {
    return view('guru.success');
})->name('guru.success');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [App\Http\Controllers\Siswa\DashboardController::class, 'index'])->name('siswa.dashboard');
    
    Route::get('/siswa/kelas/{id}', [App\Http\Controllers\Siswa\KelasController::class, 'show'])->name('siswa.kelas.show');

    // Join Kelas
    Route::get('/siswa/join-kelas', [App\Http\Controllers\Siswa\JoinKelasController::class, 'create'])->name('siswa.join.create');
    Route::post('/siswa/join-kelas', [App\Http\Controllers\Siswa\JoinKelasController::class, 'store'])->name('siswa.join.store');

    // Kuis Routes
    Route::get('/siswa/kuis/{id}', [App\Http\Controllers\Siswa\KuisController::class, 'show'])->name('siswa.kuis.show');
    Route::post('/siswa/kuis/{id}/submit', [App\Http\Controllers\Siswa\KuisController::class, 'submit'])->name('siswa.kuis.submit');
    Route::get('/siswa/kuis/{id}/hasil', [App\Http\Controllers\Siswa\KuisController::class, 'hasil'])->name('siswa.kuis.hasil');
    // Tugas Routes
Route::get('/siswa/tugas/{id}', [App\Http\Controllers\Siswa\TugasController::class, 'show'])->name('siswa.tugas.show');
Route::post('/siswa/tugas/{id}/store', [App\Http\Controllers\Siswa\TugasController::class, 'store'])->name('siswa.tugas.store');

});