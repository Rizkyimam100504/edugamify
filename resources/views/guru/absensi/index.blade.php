@extends('layouts.plain')

@section('title', 'Daftar Absensi')

@section('content')
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-list me-2"></i>Daftar Absensi
    </h4>

    @forelse($absensis as $absensi)
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold">{{ $absensi->kelas->nama_kelas }} ({{ $absensi->kelas->kode_kelas }})</h6>
                    <p class="text-muted small mb-0">
                        {{ \Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y') }} |
                        {{ \Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i') }} |
                        @if($absensi->isDibuka()) 🟢 Dibuka @else 🔴 Ditutup @endif
                    </p>
                </div>
                <a href="{{ route('guru.absensi.show', $absensi->id) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="fas fa-eye"></i> Detail
                </a>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada absensi.</p>
    @endforelse
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
@endsection