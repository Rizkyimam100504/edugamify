

<?php $__env->startSection('title', 'Hasil Kuis'); ?>

<?php $__env->startSection('content'); ?>
    <div class="text-center">
        <h4 class="fw-bold mb-2" style="color: #455A64;">🎉 Kuis Selesai!</h4>
        <p class="text-muted"><?php echo e($kuis->judul); ?></p>
        <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #1a73e8, #0f9d58); color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; margin: 15px;">
            <?php echo e($totalPoin); ?>

        </div>
        <h5 class="fw-bold" style="color: #0f9d58;">Nilai: <?php echo e($totalPoin >= 90 ? 'Memuaskan' : ($totalPoin >= 75 ? 'Bagus' : ($totalPoin >= 60 ? 'Cukup' : 'Kurang'))); ?></h5>
        <div class="row mt-4 text-start justify-content-center">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr><td><strong>Benar</strong></td><td><?php echo e($totalBenar); ?> / <?php echo e($totalSoal); ?></td></tr>
                    <tr><td><strong>Poin</strong></td><td><?php echo e($totalPoin); ?></td></tr>
                </table>
                <a href="<?php echo e(route('siswa.dashboard')); ?>" class="btn-edu-primary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/siswa/kuis/hasil.blade.php ENDPATH**/ ?>