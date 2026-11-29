@extends('layouts.plain')

@section('title', 'Materi Saya')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;"><i class="fas fa-book me-2"></i>Materi Saya</h4>
    @forelse($materi as $m)
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">{{ $m->judul }}</h6>
                    <p class="text-muted small mb-0">
                        Kelas: {{ $m->kelas->nama_kelas ?? '-' }} | Tipe: {{ $m->tipe_file }} | {{ $m->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
                <a href="{{ asset('storage/' . $m->file_path) }}" class="btn btn-sm btn-outline-primary rounded-pill" download><i class="fas fa-download me-1"></i> Download</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada materi.</p>
    @endforelse
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
@endsection