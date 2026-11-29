@extends('layouts.app')

@section('title', 'Buat Kelas Baru')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-door-open me-2"></i>Buat Kelas Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.kelas.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" placeholder="Pemrograman Web" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Guru Pengampu</label>
                <select name="guru_id" class="form-select" required>
                    <option value="">Pilih Guru...</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="2024/2025" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Buat Kelas</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
@endsection