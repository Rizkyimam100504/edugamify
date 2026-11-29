<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class UserController extends Controller
{
    // ========== GURU ==========
    public function guru(Request $request)
    {
        $search = $request->input('search');
        $users = User::where('role', 'guru')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                             ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();
        return view('admin.users.guru', compact('users', 'search'));
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $guru = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'guru',
            'is_active' => true,
        ]);

        LogAktivitas::catat(auth()->user(), 'tambah_guru', 'Menambahkan guru: ' . $guru->name);

        return redirect()->route('admin.guru')->with('success', 'Guru berhasil ditambahkan!');
    }

    public function editGuru($id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);
        return view('admin.users.edit_guru', compact('user'));
    }

    public function updateGuru(Request $request, $id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect()->route('admin.guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroyGuru($id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.guru')->with('success', 'Guru berhasil dihapus.');
    }

    // ========== SISWA ==========
    public function siswa(Request $request)
    {
        $search = $request->input('search');
        $users = User::where('role', 'siswa')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                             ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();
        return view('admin.users.siswa', compact('users', 'search'));
    }

    public function storeSiswa(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $siswa = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'siswa',
            'is_active' => true,
        ]);

        LogAktivitas::catat(auth()->user(), 'tambah_siswa', 'Menambahkan siswa: ' . $siswa->name);

        return redirect()->route('admin.siswa')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function editSiswa($id)
    {
        $user = User::where('role', 'siswa')->findOrFail($id);
        return view('admin.users.edit_siswa', compact('user'));
    }

    public function updateSiswa(Request $request, $id)
    {
        $user = User::where('role', 'siswa')->findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroySiswa($id)
    {
        $user = User::where('role', 'siswa')->findOrFail($id);
        $user->delete();

        return redirect()->route('admin.siswa')->with('success', 'Siswa berhasil dihapus.');
    }

    // ========== KELAS ==========
    public function createKelas()
    {
        $gurus = User::where('role', 'guru')->where('is_active', true)->get();
        return view('admin.kelas.create', compact('gurus'));
    }

    public function storeKelas(Request $request)
    {
        $request->validate([
            'mata_pelajaran' => 'required|string|max:100',
            'tingkat'        => 'required|in:X,XI,XII',
            'jurusan'        => 'required|in:AKL,TKJ,DKV,MPLB,MM',
            'nomor_kelas'    => 'required|integer|min:1|max:10',
            'guru_id'        => 'required|exists:users,id',
            'tahun_ajaran'   => 'required|string|max:20',
            'deskripsi'      => 'nullable|string',
        ]);

        $namaKelas = $request->mata_pelajaran . ' ' . $request->tingkat . $request->jurusan . $request->nomor_kelas;

        if (Kelas::where('nama_kelas', $namaKelas)->where('tahun_ajaran', $request->tahun_ajaran)->exists()) {
            return back()->withErrors(['nama_kelas' => 'Kelas dengan nama dan tahun ajaran yang sama sudah ada.']);
        }

        $kelas = Kelas::create([
            'nama_kelas'   => $namaKelas,
            'guru_id'      => $request->guru_id,
            'tahun_ajaran' => $request->tahun_ajaran,
            'deskripsi'    => $request->deskripsi,
            'kode_kelas'   => Kelas::generateKodeKelas(),
        ]);

        LogAktivitas::catat(auth()->user(), 'buat_kelas', 'Membuat kelas: ' . $kelas->nama_kelas);

        return redirect()->route('admin.dashboard')->with('success', 'Kelas berhasil dibuat!');
    }

    public function destroyKelas($id)
    {
        $kelas = Kelas::findOrFail($id);
        $namaKelas = $kelas->nama_kelas;
        $kelas->delete();

        LogAktivitas::catat(auth()->user(), 'hapus_kelas', 'Menghapus kelas: ' . $namaKelas);

        return redirect()->route('admin.dashboard')->with('success', 'Kelas berhasil dihapus.');
    }

    public function kelas()
    {
        $kelas = Kelas::with('guru')->latest()->get();
        return view('admin.kelas.index', compact('kelas'));
    }
}