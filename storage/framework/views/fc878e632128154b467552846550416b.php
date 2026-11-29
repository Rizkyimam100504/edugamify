

<?php $__env->startSection('title', 'Materi Saya'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;"><i class="fas fa-book me-2"></i>Materi Saya</h4>
    <?php $__empty_1 = true; $__currentLoopData = $materi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1"><?php echo e($m->judul); ?></h6>
                    <p class="text-muted small mb-0">
                        Kelas: <?php echo e($m->kelas->nama_kelas ?? '-'); ?> | Tipe: <?php echo e($m->tipe_file); ?> | <?php echo e($m->created_at->format('d M Y, H:i')); ?>

                    </p>
                </div>
                <a href="<?php echo e(asset('storage/' . $m->file_path)); ?>" class="btn btn-sm btn-outline-primary rounded-pill" download><i class="fas fa-download me-1"></i> Download</a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada materi.</p>
    <?php endif; ?>
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/materi/index.blade.php ENDPATH**/ ?>