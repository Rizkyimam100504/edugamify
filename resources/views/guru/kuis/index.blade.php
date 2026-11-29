@extends('layouts.plain')

@section('title', 'Kuis Saya')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;"><i class="fas fa-pencil-alt me-2"></i>Kuis Saya</h4>
    @forelse($kuis as $k)
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">{{ $k->judul }}</h6>
                    <p class="text-muted small mb-0">
                        Kelas: {{ $k->kelas->nama_kelas ?? '-' }} | Soal: {{ $k->soal->count() }} | Dibuat: {{ $k->created_at->format('d M Y') }}
                    </p>
                </div>
                <a href="{{ route('guru.kuis.soal', $k->id) }}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-eye me-1"></i> Lihat Soal</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada kuis.</p>
    @endforelse
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
@endsection