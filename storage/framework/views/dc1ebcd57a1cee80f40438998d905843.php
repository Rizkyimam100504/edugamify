

<?php $__env->startSection('title', 'Buat Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-list me-2"></i>Buat Absensi Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="<?php echo e(route('guru.absensi.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?> (<?php echo e($k->kode_kelas); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jam Mulai</label>
                <input type="datetime-local" name="jam_mulai" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jam Selesai</label>
                <input type="datetime-local" name="jam_selesai" class="form-control" required>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Buat Absensi</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/absensi/create.blade.php ENDPATH**/ ?>