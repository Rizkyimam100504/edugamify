
<?php $__env->startSection('title', 'Data Kelas'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-door-open me-2"></i>Data Kelas
        </h4>
        <a href="<?php echo e(route('admin.kelas.create')); ?>" class="btn-edu-primary">
            <i class="fas fa-plus me-1"></i> Buat Kelas
        </a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold"><?php echo e($k->nama_kelas); ?>

                        <span class="badge bg-primary ms-2"><?php echo e($k->kode_kelas); ?></span>
                    </h6>
                    <p class="text-muted small mb-0">
                        Guru: <?php echo e($k->guru->name ?? '-'); ?> | Tahun: <?php echo e($k->tahun_ajaran); ?>

                    </p>
                </div>
                <form method="POST" action="<?php echo e(route('admin.kelas.destroy', $k->id)); ?>" onsubmit="return confirm('Yakin hapus kelas ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <p class="text-muted">Belum ada kelas.</p>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/admin/kelas/index.blade.php ENDPATH**/ ?>