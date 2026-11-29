@extends('layouts.app')

@section('title', 'Kerjakan Kuis')

@section('content')
    <div class="quiz-header" style="background: linear-gradient(135deg, #455A64, #37474F); color: white; padding: 15px 20px; border-radius: 15px; margin-bottom: 15px;">
        <small>
    ⏰ {{ \Carbon\Carbon::parse($kuis->waktu_mulai)->format('d M Y, H:i') }} - 
    {{ \Carbon\Carbon::parse($kuis->waktu_selesai)->format('d M Y, H:i') }}
    @if(now()->greaterThan($kuis->waktu_selesai))
        <span class="badge bg-danger ms-2">Telah Berakhir</span>
    @endif
</small>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">✏️ {{ $kuis->judul }}</h5>
                <small>Durasi: {{ $kuis->durasi_menit }} menit | Poin Max: {{ $kuis->poin_max }}</small>
            </div>
            <div class="text-end">
                <span class="badge bg-warning text-dark" id="timer">⏱ {{ $kuis->durasi_menit }}:00</span>
<br><small>Sisa Waktu</small>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('siswa.kuis.submit', $kuis->id) }}">
        @csrf
        @foreach($kuis->soal as $index => $soal)
            <div class="card-custom p-3 mb-3">
                <div class="mb-2">
                    <span class="badge bg-primary">Soal {{ $index + 1 }}</span>
                    <span class="badge bg-success">{{ $soal->poin }} Poin</span>
                </div>
                {{-- Tampilkan gambar jika ada --}}
@if($soal->gambar)
    <div class="mb-3 text-center">
        <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 300px;">
    </div>
@endif

<h6 class="fw-bold mb-3">{{ $soal->pertanyaan }}</h6>
                <h6 class="fw-bold mb-3">{{ $soal->pertanyaan }}</h6>
@if($soal->gambar_path)
    <div class="mb-3 text-center">
        <img src="{{ asset('storage/' . $soal->gambar_path) }}" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 300px;">
    </div>
@endif
                @if($soal->tipe_soal === 'pilihan_ganda')
                    @foreach(['A', 'B', 'C', 'D'] as $opsi)
                        @if($soal->{'pilihan_' . strtolower($opsi)})
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="jawaban_{{ $soal->id }}" value="{{ $opsi }}" required>
                                <label class="form-check-label"><strong>{{ $opsi }}.</strong> {{ $soal->{'pilihan_' . strtolower($opsi)} }}</label>
                            </div>
                        @endif
                    @endforeach
                @elseif($soal->tipe_soal === 'benar_salah')
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="jawaban_{{ $soal->id }}" value="Benar" required>
                        <label class="form-check-label">✅ Benar</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="jawaban_{{ $soal->id }}" value="Salah" required>
                        <label class="form-check-label">❌ Salah</label>
                    </div>
                @else
                    <textarea name="jawaban_{{ $soal->id }}" class="form-control" rows="3" required placeholder="Tulis jawaban Anda di sini..."></textarea>
                @endif
            </div>
        @endforeach

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg rounded-pill px-5">
                <i class="fas fa-paper-plane me-2"></i>Kumpulkan Kuis
            </button>
        </div>
    </form>
    <script>
    let kuisSubmitted = false;

    // Fungsi untuk submit kuis
    function submitQuiz() {
        if (kuisSubmitted) return;
        kuisSubmitted = true;

        // Kirim form secara otomatis
        const form = document.querySelector('form');
        if (form) {
            form.submit();
        }
    }

    // Event: Sebelum halaman ditutup/keluar
    window.addEventListener('beforeunload', function(e) {
        if (!kuisSubmitted) {
            // Tampilkan konfirmasi (opsional)
            e.preventDefault();
            e.returnValue = 'Apakah Anda yakin ingin meninggalkan kuis? Jawaban Anda akan otomatis dikumpulkan.';
        }
    });

    // Event: Halaman tidak aktif (tab ditutup/keluar)
    window.addEventListener('pagehide', function() {
        if (!kuisSubmitted) {
            // Kirim data dengan fetch sebelum halaman benar-benar hilang
            const form = document.querySelector('form');
            if (form) {
                const formData = new FormData(form);
                navigator.sendBeacon(form.action, formData);
            }
        }
    });

    // Event: Visibility berubah (tab tidak aktif)
    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'hidden' && !kuisSubmitted) {
            const form = document.querySelector('form');
            if (form) {
                const formData = new FormData(form);
                navigator.sendBeacon(form.action, formData);
            }
        }
    });
</script>
@endsection
@section('scripts')
<script>
    // Timer mundur
    let waktuTersisa = {{ $kuis->durasi_menit * 60 }}; // dalam detik
    const timerElement = document.getElementById('timer');
    
    function updateTimer() {
        const menit = Math.floor(waktuTersisa / 60);
        const detik = waktuTersisa % 60;
        timerElement.textContent = `⏱ ${menit}:${detik.toString().padStart(2, '0')}`;
        
        if (waktuTersisa <= 0) {
            document.querySelector('form').submit();
        } else {
            waktuTersisa--;
        }
    }
    
    setInterval(updateTimer, 1000);
</script>
@endsection