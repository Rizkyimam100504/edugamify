@extends('layouts.admin')

@section('title', 'Buat Kelas Baru')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-door-open me-2"></i>Buat Kelas Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 650px;">
        <form method="POST" action="{{ route('admin.kelas.store') }}">
            @csrf

            {{-- Mata Pelajaran --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control" placeholder="Contoh: B.Indonesia, Matematika" required>
            </div>

            {{-- Tingkat Kelas --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="tingkat" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            {{-- Jurusan --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Jurusan</label>
                <select name="jurusan" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="AKL">AKL</option>
                    <option value="TKJ">TKJ</option>
                    <option value="DKV">DKV</option>
                    <option value="MPLB">MPLB</option>
                    <option value="MM">MM</option>
                </select>
            </div>

            {{-- Nomor Kelas --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor Kelas</label>
                <select name="nomor_kelas" class="form-select" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            {{-- Guru Pengampu --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Guru Pengampu</label>
                <select name="guru_id" class="form-select" required>
                    <option value="">Pilih Guru...</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tahun Ajaran --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="2024/2025" required>
            </div>

            {{-- Deskripsi Opsional --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
            </div>

            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Buat Kelas</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection