

<?php $__env->startSection('title', 'Kumpulkan Tugas'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-upload me-2"></i>Kumpulkan Tugas
    </h4>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="card-custom p-4" style="max-width: 600px;">
        <h5 class="fw-bold"><?php echo e($tugas->judul); ?></h5>
        <p class="text-muted mb-1">Deadline: <?php echo e(\Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i')); ?></p>
        <p class="text-muted mb-3">Poin Maksimal: <?php echo e($tugas->poin_max); ?></p>

        <?php if($tugas->deskripsi): ?>
            <div class="alert alert-info"><?php echo e($tugas->deskripsi); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('siswa.tugas.store', $tugas->id)); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">File Jawaban</label>
                <input type="file" name="file_jawaban" class="form-control" required>
                <small class="text-muted">Format: PDF, DOC, JPG, PNG (Max 10MB)</small>
            </div>

            <button type="submit" class="btn-edu-primary"><i class="fas fa-paper-plane me-1"></i> Kumpulkan</button>
            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/siswa/tugas/show.blade.php ENDPATH**/ ?>