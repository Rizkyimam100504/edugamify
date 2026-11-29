

<?php $__env->startSection('title', 'Daftar Siswa - ' . $kelas->nama_kelas); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-users me-2"></i>Daftar Siswa
        </h4>
        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-custom p-3 mb-3">
        <h5 class="fw-bold"><?php echo e($kelas->nama_kelas); ?> 
            <span class="badge bg-primary ms-2"><?php echo e($kelas->kode_kelas); ?></span>
        </h5>
        <p class="text-muted small">Tahun Ajaran: <?php echo e($kelas->tahun_ajaran); ?> | Total Siswa: <?php echo e($kelas->siswa->count()); ?></p>
    </div>

    <?php if($kelas->siswa->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Bergabung Pada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $kelas->siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($siswa->name); ?></td>
                            <td><?php echo e($siswa->email); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($siswa->pivot->bergabung_pada)->format('d M Y, H:i')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card-custom p-4 text-center">
            <p class="text-muted">Belum ada siswa yang bergabung di kelas ini.</p>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/kelas/siswa.blade.php ENDPATH**/ ?>