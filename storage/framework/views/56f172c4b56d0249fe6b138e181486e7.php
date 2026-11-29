

<?php $__env->startSection('title', 'Detail Tugas'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-eye me-2"></i><?php echo e($tugas->judul); ?>

    </h4>

    <div class="card-custom p-3 mb-3">
        <p><strong>Kelas:</strong> <?php echo e($tugas->kelas->nama_kelas); ?> (<?php echo e($tugas->kelas->kode_kelas); ?>)</p>
        <p><strong>Deadline:</strong> <?php echo e(\Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i')); ?></p>
        <p><strong>Poin Maksimal:</strong> <?php echo e($tugas->poin_max); ?></p>
        <?php if($tugas->deskripsi): ?>
            <p><strong>Deskripsi:</strong> <?php echo e($tugas->deskripsi); ?></p>
        <?php endif; ?>
    </div>

    <h5 class="fw-bold" style="color: #455A64;">
        <i class="fas fa-users me-2"></i>Siswa yang Mengumpulkan (<?php echo e($tugas->jawabanTugas->count()); ?>)
    </h5>

    <?php $__empty_1 = true; $__currentLoopData = $tugas->jawabanTugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jawaban): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-custom p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <strong><?php echo e($jawaban->siswa->name ?? '-'); ?></strong>
                    <small class="text-muted ms-2">(<?php echo e($tugas->kelas->nama_kelas ?? '-'); ?>)</small>
                    <p class="text-muted small mb-0">
                        Dikumpulkan: <?php echo e($jawaban->submitted_at ? \Carbon\Carbon::parse($jawaban->submitted_at)->format('d M Y, H:i') : '-'); ?>

                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                    
                    <form method="POST" action="<?php echo e(route('guru.tugas.nilai', $jawaban->id)); ?>" class="d-flex align-items-center gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="number" name="nilai" class="form-control form-control-sm" style="width: 80px;" 
                               value="<?php echo e($jawaban->nilai ?? ''); ?>" min="0" max="<?php echo e($tugas->poin_max); ?>" placeholder="Nilai">
                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill" title="Simpan Nilai">
                            <i class="fas fa-save"></i>
                        </button>
                    </form>
                    <a href="<?php echo e(asset('storage/' . $jawaban->file_path)); ?>" class="btn btn-outline-primary btn-sm rounded-pill" download>
                        <i class="fas fa-download me-1"></i> Download
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada siswa yang mengumpulkan.</p>
    <?php endif; ?>

    <a href="<?php echo e(route('guru.tugas.index')); ?>" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/tugas/show.blade.php ENDPATH**/ ?>