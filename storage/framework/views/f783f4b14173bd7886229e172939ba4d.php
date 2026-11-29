

<?php $__env->startSection('title', 'Daftar Tugas'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-tasks me-2"></i>Daftar Tugas
    </h4>

    <?php $__empty_1 = true; $__currentLoopData = $tugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1"><?php echo e($t->judul); ?></h6>
                    <p class="text-muted small mb-0">
                        Kelas: <?php echo e($t->kelas->nama_kelas ?? '-'); ?> | Terkumpul: <?php echo e($t->jawaban_tugas_count); ?> siswa
                    </p>
                </div>
                <a href="<?php echo e(route('guru.tugas.show', $t->id)); ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="fas fa-eye me-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada tugas.</p>
    <?php endif; ?>
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/tugas/index.blade.php ENDPATH**/ ?>