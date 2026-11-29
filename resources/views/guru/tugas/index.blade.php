@extends('layouts.plain')

@section('title', 'Daftar Tugas')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-tasks me-2"></i>Daftar Tugas
    </h4>

    @forelse($tugas as $t)
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">{{ $t->judul }}</h6>
                    <p class="text-muted small mb-0">
                        Kelas: {{ $t->kelas->nama_kelas ?? '-' }} | Terkumpul: {{ $t->jawaban_tugas_count }} siswa
                    </p>
                </div>
                <a href="{{ route('guru.tugas.show', $t->id) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="fas fa-eye me-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada tugas.</p>
    @endforelse
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
@endsection