

<?php $__env->startSection('title', 'Daftar Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-list me-2"></i>Daftar Absensi
    </h4>

    <?php $__empty_1 = true; $__currentLoopData = $absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold"><?php echo e($absensi->kelas->nama_kelas); ?> (<?php echo e($absensi->kelas->kode_kelas); ?>)</h6>
                    <p class="text-muted small mb-0">
                        <?php echo e(\Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y')); ?> |
                        <?php echo e(\Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i')); ?> |
                        <?php if($absensi->isDibuka()): ?> 🟢 Dibuka <?php else: ?> 🔴 Ditutup <?php endif; ?>
                    </p>
                </div>
                <a href="<?php echo e(route('guru.absensi.show', $absensi->id)); ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="fas fa-eye"></i> Detail
                </a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada absensi.</p>
    <?php endif; ?>
    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/absensi/index.blade.php ENDPATH**/ ?>