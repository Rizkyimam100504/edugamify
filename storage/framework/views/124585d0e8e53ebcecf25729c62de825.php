

<?php $__env->startSection('title', 'Buat Kuis'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-pencil-alt me-2"></i>Buat Kuis Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 600px;">
        <form method="POST" action="<?php echo e(route('guru.kuis.store')); ?>">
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
                <label class="form-label fw-semibold">Judul Kuis</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Durasi (Menit)</label>
                <input type="number" name="durasi_menit" class="form-control" value="30" required>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-save me-1"></i> Simpan & Tambah Soal</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/kuis/create.blade.php ENDPATH**/ ?>