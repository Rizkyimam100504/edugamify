@extends('layouts.plain')

@section('title', 'Buat Tugas')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-tasks me-2"></i>Buat Tugas Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="{{ route('guru.tugas.store') }}" enctype="multipart/form-data">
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
                <label class="form-label fw-semibold">Judul Tugas</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deadline</label>
                <input type="datetime-local" name="deadline" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Poin Maksimal</label>
                <input type="number" name="poin_max" class="form-control" value="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">File Lampiran (Opsional)</label>
                <input type="file" name="file" class="form-control">
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Simpan Tugas</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection