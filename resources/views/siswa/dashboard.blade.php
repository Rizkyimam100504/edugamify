@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<style>
    .poin-box {
        background: linear-gradient(135deg, #1a3a4a, #0d2130);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        color: white;
        margin-bottom: 15px;
    }
    
    .achievement-panel {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        text-align: left;
        margin-top: 15px;
    }
    
    .badge-utama {
        background: linear-gradient(135deg, #ffd700, #ffed4a);
        color: #5c4a00;
        font-weight: 700;
        font-size: 1rem;
        padding: 10px 20px;
        border-radius: 30px;
        display: inline-block;
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
        margin-bottom: 15px;
    }
    
    .badge-item {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin: 3px;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    
    .badge-item.unlocked {
        background: #fffde7;
        color: #5c4a00;
        border-color: #ffd700;
    }
    
    .badge-item.unlocked:hover {
        background: #ffd700;
        transform: scale(1.05);
    }
    
    .badge-item.locked {
        background: #f5f5f5;
        color: #aaa;
        border-color: #ddd;
        cursor: not-allowed;
    }
    
    .btn-achievement {
        background: #455A64;
        color: white;
        border: none;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-achievement:hover {
        background: #1a73e8;
        transform: translateY(-2px);
    }
</style>

<div class="row mb-4">
    <div class="col-md-8">
        <h4 class="fw-bold" style="color: #455A64;">
            👋 Selamat Datang, {{ Auth::user()->name }}!
        </h4>
        <p class="text-muted">Lanjutkan pembelajaranmu dan raih achievement!</p>
    </div>
    <div class="col-md-4">
        {{-- Total Poin --}}
        <div class="poin-box">
            <small>Total Poin</small>
            <h3 class="mb-0">{{ $totalPoin }}</h3>
            <small>⭐ Poin</small>
        </div>

        {{-- Tombol Achievement --}}
        <button class="btn-achievement" onclick="toggleAchievement()">
            <i class="fas fa-medal me-1"></i> Achievement
        </button>

        {{-- Panel Achievement (sembunyi default) --}}
        <div class="achievement-panel" id="achievementPanel" style="display: none;">
            @if($achievements->count() > 0)
                {{-- Badge Utama (yang dipilih) --}}
                <div class="text-center mb-3">
                    <span class="badge-utama" id="badgeUtama">
                        {{ $achievements->last()->icon }} {{ $achievements->last()->nama }}
                    </span>
                </div>

                {{-- Badge yang Sudah Diperoleh --}}
                <h6 class="fw-bold small text-success mb-2">✅ Sudah Diperoleh</h6>
                <div class="mb-3">
                    @foreach($achievements as $ach)
                        <span class="badge-item unlocked" onclick="pilihBadge('{{ $ach->icon }}', '{{ $ach->nama }}')" title="{{ $ach->deskripsi }}">
                            {{ $ach->icon }} {{ $ach->nama }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-muted small text-center mb-3">Belum ada achievement.</p>
            @endif

            {{-- Badge yang Belum Diperoleh --}}
            @php $belumDiperoleh = $allAchievements->whereNotIn('id', $achievements->pluck('id')); @endphp
            @if($belumDiperoleh->count() > 0)
                <h6 class="fw-bold small text-secondary mb-2">🔒 Belum Diperoleh</h6>
                <div>
                    @foreach($belumDiperoleh as $ach)
                        <span class="badge-item locked" title="{{ $ach->deskripsi }}">
                            {{ $ach->icon }} {{ $ach->nama }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Pesan --}}
@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
@endif

{{-- Tombol Gabung Kelas --}}
<div class="mb-4">
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#joinModal">
        <i class="fas fa-plus me-1"></i> Gabung Kelas
    </button>
</div>

{{-- Kelas Saya --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0" style="color: #455A64;">
        <i class="fas fa-graduation-cap text-primary me-2"></i>Kelas Saya
    </h5>
    @if($achievements->count() > 0)
        <span class="badge-utama" id="badgeUtamaDisplay">
            {{ $achievements->last()->icon }} {{ $achievements->last()->nama }}
        </span>
    @endif
</div>

@if($kelasDiikuti->count() > 0)
    @foreach($kelasDiikuti as $kelas)
        <a href="{{ route('siswa.kelas.show', $kelas->id) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-3 border-start border-primary border-4">
                <h6 class="fw-bold text-dark">{{ $kelas->nama_kelas }}
                    <span class="badge bg-primary ms-2">{{ $kelas->kode_kelas }}</span>
                </h6>
                <p class="text-muted small mb-2">Guru: {{ $kelas->guru->name ?? '-' }} | Tahun: {{ $kelas->tahun_ajaran }}</p>
                <a href="{{ route('kelas.leaderboard', $kelas->id) }}" class="btn btn-outline-warning btn-sm rounded-pill">
                    <i class="fas fa-trophy me-1"></i> Leaderboard
                </a>
            </div>
        </a>
    @endforeach
@else
    <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
        <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
        <p class="text-muted">Belum bergabung ke kelas. Klik "Gabung Kelas" untuk memasukkan kode.</p>
    </div>
@endif

{{-- Modal Gabung Kelas --}}
<div class="modal fade" id="joinModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">Gabung Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('siswa.join.store') }}">
                @csrf
                <div class="modal-body">
                    <label class="form-label">Kode Kelas</label>
                    <input type="text" name="kode_kelas" class="form-control rounded-3" placeholder="Masukkan kode kelas" required>
                    <small class="text-muted">Mintalah kode kelas kepada guru Anda</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill">Gabung</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleAchievement() {
        const panel = document.getElementById('achievementPanel');
        panel.style.display = (panel.style.display === 'none') ? 'block' : 'none';
    }
    
    function pilihBadge(icon, nama) {
        // Update badge di dalam panel
        const badgeUtama = document.getElementById('badgeUtama');
        badgeUtama.textContent = icon + ' ' + nama;
        
        // Update badge di samping "Kelas Saya"
        const badgeUtamaDisplay = document.getElementById('badgeUtamaDisplay');
        badgeUtamaDisplay.textContent = icon + ' ' + nama;
    }
</script>
@endsection