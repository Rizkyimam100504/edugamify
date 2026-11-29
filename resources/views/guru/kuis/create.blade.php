@extends('layouts.plain')

@section('title', 'Buat Kuis')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-pencil-alt me-2"></i>Buat Kuis Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="{{ route('guru.kuis.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ $k->kode_kelas }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Kuis</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Durasi (Menit)</label>
                <input type="number" name="durasi_menit" class="form-control" value="30" required>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Simpan & Tambah Soal</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection