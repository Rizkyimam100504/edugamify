
<?php $__env->startSection('title', 'Edit Siswa'); ?>
<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">Edit Siswa</h4>
    <div class="card-custom p-4" style="max-width: 500px;">
        <form method="POST" action="<?php echo e(route('admin.siswa.update', $user->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="<?php echo e($user->name); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo e($user->email); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru (kosongkan jika tidak diganti)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn-edu-primary">Simpan Perubahan</button>
            <a href="<?php echo e(route('admin.siswa')); ?>" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/admin/users/edit_siswa.blade.php ENDPATH**/ ?>