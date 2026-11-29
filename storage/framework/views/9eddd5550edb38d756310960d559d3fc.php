

<?php $__env->startSection('title', 'Kerjakan Kuis'); ?>

<?php $__env->startSection('content'); ?>
    <div class="quiz-header" style="background: linear-gradient(135deg, #455A64, #37474F); color: white; padding: 15px 20px; border-radius: 15px; margin-bottom: 15px;">
        <small>
    ⏰ <?php echo e(\Carbon\Carbon::parse($kuis->waktu_mulai)->format('d M Y, H:i')); ?> - 
    <?php echo e(\Carbon\Carbon::parse($kuis->waktu_selesai)->format('d M Y, H:i')); ?>

    <?php if(now()->greaterThan($kuis->waktu_selesai)): ?>
        <span class="badge bg-danger ms-2">Telah Berakhir</span>
    <?php endif; ?>
</small>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">✏️ <?php echo e($kuis->judul); ?></h5>
                <small>Durasi: <?php echo e($kuis->durasi_menit); ?> menit | Poin Max: <?php echo e($kuis->poin_max); ?></small>
            </div>
            <div class="text-end">
                <span class="badge bg-warning text-dark" id="timer">⏱ <?php echo e($kuis->durasi_menit); ?>:00</span>
<br><small>Sisa Waktu</small>
            </div>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('siswa.kuis.submit', $kuis->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $kuis->soal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $soal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card-custom p-3 mb-3">
                <div class="mb-2">
                    <span class="badge bg-primary">Soal <?php echo e($index + 1); ?></span>
                    <span class="badge bg-success"><?php echo e($soal->poin); ?> Poin</span>
                </div>
                
<?php if($soal->gambar): ?>
    <div class="mb-3 text-center">
        <img src="<?php echo e(asset('storage/' . $soal->gambar)); ?>" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 300px;">
    </div>
<?php endif; ?>

<h6 class="fw-bold mb-3"><?php echo e($soal->pertanyaan); ?></h6>
                <h6 class="fw-bold mb-3"><?php echo e($soal->pertanyaan); ?></h6>
<?php if($soal->gambar_path): ?>
    <div class="mb-3 text-center">
        <img src="<?php echo e(asset('storage/' . $soal->gambar_path)); ?>" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 300px;">
    </div>
<?php endif; ?>
                <?php if($soal->tipe_soal === 'pilihan_ganda'): ?>
                    <?php $__currentLoopData = ['A', 'B', 'C', 'D']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opsi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($soal->{'pilihan_' . strtolower($opsi)}): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="jawaban_<?php echo e($soal->id); ?>" value="<?php echo e($opsi); ?>" required>
                                <label class="form-check-label"><strong><?php echo e($opsi); ?>.</strong> <?php echo e($soal->{'pilihan_' . strtolower($opsi)}); ?></label>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php elseif($soal->tipe_soal === 'benar_salah'): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="jawaban_<?php echo e($soal->id); ?>" value="Benar" required>
                        <label class="form-check-label">✅ Benar</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="jawaban_<?php echo e($soal->id); ?>" value="Salah" required>
                        <label class="form-check-label">❌ Salah</label>
                    </div>
                <?php else: ?>
                    <textarea name="jawaban_<?php echo e($soal->id); ?>" class="form-control" rows="3" required placeholder="Tulis jawaban Anda di sini..."></textarea>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
    // Timer mundur
    let waktuTersisa = <?php echo e($kuis->durasi_menit * 60); ?>; // dalam detik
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/siswa/kuis/show.blade.php ENDPATH**/ ?>