

<?php $__env->startSection('title', 'Kuis Saya'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;"><i class="fas fa-pencil-alt me-2"></i>Kuis Saya</h4>
    <?php $__empty_1 = true; $__currentLoopData = $kuis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1"><?php echo e($k->judul); ?></h6>
                    <p class="text-muted small mb-0">
                        Kelas: <?php echo e($k->kelas->nama_kelas ?? '-'); ?> | Soal: <?php echo e($k->soal->count()); ?> | Dibuat: <?php echo e($k->created_at->format('d M Y')); ?>

                    </p>
                </div>
                <a href="<?php echo e(route('guru.kuis.soal', $k->id)); ?>" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-eye me-1"></i> Lihat Soal</a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada kuis.</p>
    <?php endif; ?>
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/kuis/index.blade.php ENDPATH**/ ?>