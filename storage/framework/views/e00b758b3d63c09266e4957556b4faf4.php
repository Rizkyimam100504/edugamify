

<?php $__env->startSection('title', 'Upload Materi'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-file-upload me-2"></i>Upload Materi Baru
    </h4>

    <div class="card-custom p-4" style="max-width: 650px;">
        <form method="POST" action="<?php echo e(route('guru.materi.store')); ?>" enctype="multipart/form-data">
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
                <label class="form-label fw-semibold">Judul Materi</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tipe Materi</label>
                <select name="tipe_file" id="tipe_file" class="form-select" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="pdf">PDF</option>
                    <option value="image">Gambar</option>
                    <option value="doc">Dokumen</option>
                    <option value="video">Video</option>
                    <option value="link">Link</option>
                </select>
            </div>
            <div class="mb-3" id="file_input">
                <label class="form-label fw-semibold">File (Max 10MB)</label>
                <input type="file" name="file" class="form-control">
            </div>
            <div class="mb-3" id="link_input" style="display:none;">
                <label class="form-label fw-semibold">URL Link</label>
                <input type="url" name="link_url" class="form-control" placeholder="https://...">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn-edu-primary"><i class="fas fa-upload me-1"></i> Upload Materi</button>
            <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill ms-2">Batal</a>
        </form>
    </div>

    <script>
        document.getElementById('tipe_file').addEventListener('change', function() {
            if (this.value === 'link') {
                document.getElementById('file_input').style.display = 'none';
                document.getElementById('link_input').style.display = 'block';
            } else {
                document.getElementById('file_input').style.display = 'block';
                document.getElementById('link_input').style.display = 'none';
            }
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/materi/create.blade.php ENDPATH**/ ?>