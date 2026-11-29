

<?php $__env->startSection('title', 'Leaderboard - ' . $kelas->nama_kelas); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-trophy me-2"></i>Leaderboard <?php echo e($kelas->nama_kelas); ?>

    </h4>
    <p class="text-muted">Kode: <?php echo e($kelas->kode_kelas); ?> | Tahun: <?php echo e($kelas->tahun_ajaran); ?></p>

    <div class="card-custom p-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Siswa</th>
                    <th>Total Poin</th>
                    <th>Kuis Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($index == 0 ? 'table-warning' : ''); ?>">
                        <td>
                            <?php if($index == 0): ?> 🥇
                            <?php elseif($index == 1): ?> 🥈
                            <?php elseif($index == 2): ?> 🥉
                            <?php else: ?> <?php echo e($index + 1); ?>

                            <?php endif; ?>
                        </td>
                        <td><?php echo e($row->name); ?></td>
                        <td><strong><?php echo e($row->total_poin); ?></strong></td>
                        <td><?php echo e($row->total_kuis); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data kuis.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-secondary rounded-pill mt-3">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/leaderboard/show.blade.php ENDPATH**/ ?>