@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-eye me-2"></i>{{ $tugas->judul }}
    </h4>

    <div class="card-custom p-3 mb-3">
        <p><strong>Kelas:</strong> {{ $tugas->kelas->nama_kelas }} ({{ $tugas->kelas->kode_kelas }})</p>
        <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i') }}</p>
        <p><strong>Poin Maksimal:</strong> {{ $tugas->poin_max }}</p>
        @if($tugas->deskripsi)
            <p><strong>Deskripsi:</strong> {{ $tugas->deskripsi }}</p>
        @endif
    </div>

    <h5 class="fw-bold" style="color: #455A64;">
        <i class="fas fa-users me-2"></i>Siswa yang Mengumpulkan ({{ $tugas->jawabanTugas->count() }})
    </h5>

    @forelse($tugas->jawabanTugas as $jawaban)
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $jawaban->siswa->name ?? '-' }}</strong>
                    <p class="text-muted small mb-0">
                        Dikumpulkan: {{ $jawaban->submitted_at ? \Carbon\Carbon::parse($jawaban->submitted_at)->format('d M Y, H:i') : '-' }}
                    </p>
                </div>
                <a href="{{ asset('storage/' . $jawaban->file_path) }}" class="btn btn-outline-success btn-sm rounded-pill" download>
                    <i class="fas fa-download me-1"></i> Download
                </a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada siswa yang mengumpulkan.</p>
    @endforelse

    <a href="{{ route('guru.tugas.index') }}" class="btn btn-outline-secondary rounded-pill mt-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
@endsection