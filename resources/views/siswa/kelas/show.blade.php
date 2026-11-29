@extends('layouts.app')

@section('title', $kelas->nama_kelas)

@section('content')
    <h4 class="fw-bold mb-2" style="color: #455A64;">
        📐 {{ $kelas->nama_kelas }}
    </h4>
    <p class="text-muted small">
        Guru: {{ $kelas->guru->name }} | Kode: {{ $kelas->kode_kelas }} | {{ $kelas->tahun_ajaran }}
    </p>

    {{-- Tab Navigasi --}}
    <ul class="nav nav-pills mb-4" id="kelasTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="materi-tab" data-bs-toggle="pill" data-bs-target="#materi" type="button" role="tab">📄 Materi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tugas-tab" data-bs-toggle="pill" data-bs-target="#tugas" type="button" role="tab">📝 Tugas</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kuis-tab" data-bs-toggle="pill" data-bs-target="#kuis" type="button" role="tab">✏️ Kuis</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="absensi-tab" data-bs-toggle="pill" data-bs-target="#absensi" type="button" role="tab">📋 Absensi</button>
        </li>
    </ul>
{{-- Input Pencarian --}}
<div class="mb-3">
    <input type="text" id="searchInput" class="form-control rounded-pill" placeholder="🔍 Cari materi, tugas, atau kuis...">
</div>
    {{-- Konten Tab --}}
    <div class="tab-content" id="kelasTabContent">
        {{-- Tab Materi --}}
        <div class="tab-pane fade show active" id="materi" role="tabpanel">
            @forelse($kelas->materi as $materi)
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $materi->judul }}</h6>
                            <p class="text-muted small mb-0">
    Tipe: {{ $materi->tipe_file }} | Diunggah: {{ $materi->created_at->format('d M Y, H:i') }}
</p>
                            @if($materi->deskripsi) <p class="text-muted small mt-1">{{ $materi->deskripsi }}</p> @endif
                        </div>
                        @if($materi->tipe_file === 'link')
                            <a href="{{ $materi->file_path }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill"><i class="fas fa-external-link-alt me-1"></i> Buka Link</a>
                        @else
                            <a href="{{ asset('storage/' . $materi->file_path) }}" class="btn btn-outline-primary btn-sm rounded-pill" download><i class="fas fa-download me-1"></i> Download</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada materi</p></div>
            @endforelse
        </div>

        {{-- Tab Tugas --}}
        <div class="tab-pane fade" id="tugas" role="tabpanel">
            @forelse($kelas->tugas as $tugas)
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $tugas->judul }}</h6>
                           <p class="text-muted small mb-0">
    Deadline: {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i') }} | Poin Max: {{ $tugas->poin_max }}
</p>

{{-- Tampilkan nilai jika sudah dinilai --}}
@php
    $jawabanSaya = \App\Models\JawabanTugas::where('tugas_id', $tugas->id)
        ->where('siswa_id', Auth::id())
        ->first();
@endphp
@if($jawabanSaya && $jawabanSaya->nilai !== null)
    <p class="text-success small mb-0 fw-bold">
        ✅ Nilai Kamu: {{ $jawabanSaya->nilai }} / {{ $tugas->poin_max }}
    </p>
@elseif($jawabanSaya && $jawabanSaya->nilai === null)
    <p class="text-warning small mb-0">
        ⏳ Sudah dikumpulkan, belum dinilai
    </p>
@endif
                        </div>
                        <a href="{{ route('siswa.tugas.show', $tugas->id) }}" class="btn btn-outline-success btn-sm rounded-pill"><i class="fas fa-upload me-1"></i> Kumpulkan</a>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada tugas</p></div>
            @endforelse
        </div>

     {{-- Tab Kuis --}}
<div class="tab-pane fade" id="kuis" role="tabpanel">
    @forelse($kelas->kuis as $kuis)
        @if(!\App\Models\JawabanSiswa::where('siswa_id', Auth::id())->where('kuis_id', $kuis->id)->exists())
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $kuis->judul }}</h6>
                        <p class="text-muted small mb-0">
    Durasi: {{ $kuis->durasi_menit }} menit | Poin Max: {{ $kuis->poin_max }}<br>
    Mulai: {{ \Carbon\Carbon::parse($kuis->waktu_mulai)->format('d M Y, H:i') }} | 
    Selesai: {{ \Carbon\Carbon::parse($kuis->waktu_selesai)->format('d M Y, H:i') }}
</p>
                    </div>
                    <a href="{{ route('siswa.kuis.show', $kuis->id) }}" class="btn btn-outline-success btn-sm rounded-pill">
                        <i class="fas fa-play me-1"></i> Mulai
                    </a>
                </div>
            </div>
        @endif
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
            <p class="text-muted">Belum ada kuis</p>
        </div>
    @endforelse
</div>

        {{-- Tab Absensi --}}
        <div class="tab-pane fade" id="absensi" role="tabpanel">
            @php
                $absensis = \App\Models\Absensi::where('kelas_id', $kelas->id)->latest()->get();
            @endphp
            @forelse($absensis as $absensi)
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1">{{ \Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y') }}</h6>
                            <p class="text-muted small mb-0">Jam: {{ \Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i') }} | 
                            @if($absensi->isDibuka()) 🟢 Dibuka @else 🔴 Ditutup @endif</p>
                        </div>
                        <a href="{{ route('siswa.absensi.checkin', $absensi->token_absensi) }}" class="btn btn-outline-success btn-sm rounded-pill"><i class="fas fa-check-circle me-1"></i> Check-in</a>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada absensi.</p></div>
            @endforelse
        </div>
    </div>
    @section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        // Cari semua card di dalam tab-content
        document.querySelectorAll('#kelasTabContent .card').forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endsection
@endsection