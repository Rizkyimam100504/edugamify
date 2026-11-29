

<?php $__env->startSection('title', $kelas->nama_kelas); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-2" style="color: #455A64;">
        📐 <?php echo e($kelas->nama_kelas); ?>

    </h4>
    <p class="text-muted small">
        Guru: <?php echo e($kelas->guru->name); ?> | Kode: <?php echo e($kelas->kode_kelas); ?> | <?php echo e($kelas->tahun_ajaran); ?>

    </p>

    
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

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control rounded-pill" placeholder="🔍 Cari materi, tugas, atau kuis...">
</div>
    
    <div class="tab-content" id="kelasTabContent">
        
        <div class="tab-pane fade show active" id="materi" role="tabpanel">
            <?php $__empty_1 = true; $__currentLoopData = $kelas->materi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $materi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1"><?php echo e($materi->judul); ?></h6>
                            <p class="text-muted small mb-0">
    Tipe: <?php echo e($materi->tipe_file); ?> | Diunggah: <?php echo e($materi->created_at->format('d M Y, H:i')); ?>

</p>
                            <?php if($materi->deskripsi): ?> <p class="text-muted small mt-1"><?php echo e($materi->deskripsi); ?></p> <?php endif; ?>
                        </div>
                        <?php if($materi->tipe_file === 'link'): ?>
                            <a href="<?php echo e($materi->file_path); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill"><i class="fas fa-external-link-alt me-1"></i> Buka Link</a>
                        <?php else: ?>
                            <a href="<?php echo e(asset('storage/' . $materi->file_path)); ?>" class="btn btn-outline-primary btn-sm rounded-pill" download><i class="fas fa-download me-1"></i> Download</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada materi</p></div>
            <?php endif; ?>
        </div>

        
        <div class="tab-pane fade" id="tugas" role="tabpanel">
            <?php $__empty_1 = true; $__currentLoopData = $kelas->tugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tugas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1"><?php echo e($tugas->judul); ?></h6>
                           <p class="text-muted small mb-0">
    Deadline: <?php echo e(\Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i')); ?> | Poin Max: <?php echo e($tugas->poin_max); ?>

</p>


<?php
    $jawabanSaya = \App\Models\JawabanTugas::where('tugas_id', $tugas->id)
        ->where('siswa_id', Auth::id())
        ->first();
?>
<?php if($jawabanSaya && $jawabanSaya->nilai !== null): ?>
    <p class="text-success small mb-0 fw-bold">
        ✅ Nilai Kamu: <?php echo e($jawabanSaya->nilai); ?> / <?php echo e($tugas->poin_max); ?>

    </p>
<?php elseif($jawabanSaya && $jawabanSaya->nilai === null): ?>
    <p class="text-warning small mb-0">
        ⏳ Sudah dikumpulkan, belum dinilai
    </p>
<?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('siswa.tugas.show', $tugas->id)); ?>" class="btn btn-outline-success btn-sm rounded-pill"><i class="fas fa-upload me-1"></i> Kumpulkan</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada tugas</p></div>
            <?php endif; ?>
        </div>

     
<div class="tab-pane fade" id="kuis" role="tabpanel">
    <?php $__empty_1 = true; $__currentLoopData = $kelas->kuis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kuis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php if(!\App\Models\JawabanSiswa::where('siswa_id', Auth::id())->where('kuis_id', $kuis->id)->exists()): ?>
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1"><?php echo e($kuis->judul); ?></h6>
                        <p class="text-muted small mb-0">
    Durasi: <?php echo e($kuis->durasi_menit); ?> menit | Poin Max: <?php echo e($kuis->poin_max); ?><br>
    Mulai: <?php echo e(\Carbon\Carbon::parse($kuis->waktu_mulai)->format('d M Y, H:i')); ?> | 
    Selesai: <?php echo e(\Carbon\Carbon::parse($kuis->waktu_selesai)->format('d M Y, H:i')); ?>

</p>
                    </div>
                    <a href="<?php echo e(route('siswa.kuis.show', $kuis->id)); ?>" class="btn btn-outline-success btn-sm rounded-pill">
                        <i class="fas fa-play me-1"></i> Mulai
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
            <p class="text-muted">Belum ada kuis</p>
        </div>
    <?php endif; ?>
</div>

        
        <div class="tab-pane fade" id="absensi" role="tabpanel">
            <?php
                $absensis = \App\Models\Absensi::where('kelas_id', $kelas->id)->latest()->get();
            ?>
            <?php $__empty_1 = true; $__currentLoopData = $absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1"><?php echo e(\Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y')); ?></h6>
                            <p class="text-muted small mb-0">Jam: <?php echo e(\Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i')); ?> | 
                            <?php if($absensi->isDibuka()): ?> 🟢 Dibuka <?php else: ?> 🔴 Ditutup <?php endif; ?></p>
                        </div>
                        <a href="<?php echo e(route('siswa.absensi.checkin', $absensi->token_absensi)); ?>" class="btn btn-outline-success btn-sm rounded-pill"><i class="fas fa-check-circle me-1"></i> Check-in</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card border-0 shadow-sm rounded-4 p-3 text-center"><p class="text-muted">Belum ada absensi.</p></div>
            <?php endif; ?>
        </div>
    </div>
    <?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/siswa/kelas/show.blade.php ENDPATH**/ ?>