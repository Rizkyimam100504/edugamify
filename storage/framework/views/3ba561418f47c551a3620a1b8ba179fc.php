

<?php $__env->startSection('title', 'Tambah Soal'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-list me-2"></i>Tambah Soal - <?php echo e($kuis->judul); ?>

    </h4>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <h5 class="fw-bold" style="color: #455A64;">Daftar Soal (<?php echo e($soals->count()); ?>)</h5>
    <?php $__empty_1 = true; $__currentLoopData = $soals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $soal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-custom p-3 mb-2">
            <p><strong>Soal <?php echo e($index + 1); ?>:</strong> <?php echo e($soal->pertanyaan); ?></p>
            <small>Tipe: <?php echo e($soal->tipe_soal); ?> | Poin: <?php echo e($soal->poin); ?></small>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">Belum ada soal.</p>
    <?php endif; ?>

    <hr>

   
<h5 class="fw-bold" style="color: #455A64;">Tambah Soal Baru</h5>
<div class="card-custom p-4" style="max-width: 600px;">
    <form method="POST" action="<?php echo e(route('guru.kuis.soal.store', $kuis->id)); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, PNG, GIF.</small>
        </div>
        <script>
document.querySelector('input[type="file"]').addEventListener('change', function() {
    const file = this.files[0];
    if (file && file.size > 2097152) { // 2MB dalam bytes
        alert('Ukuran file terlalu besar! Maksimal 2MB.');
        this.value = ''; // Kosongkan input file
    }
});
</script>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Pertanyaan</label>
            <textarea name="pertanyaan" class="form-control" rows="3" required></textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Tipe Soal</label>
            <select name="tipe_soal" id="tipe_soal" class="form-select" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="pilihan_ganda">Pilihan Ganda</option>
                <option value="benar_salah">Benar/Salah</option>
                <option value="essay">Essay</option>
            </select>
        </div>
        
        
        <div id="pilihan_container">
            <div class="row">
                <div class="col-md-6 mb-2"><label>A</label><input type="text" name="pilihan_a" class="form-control"></div>
                <div class="col-md-6 mb-2"><label>B</label><input type="text" name="pilihan_b" class="form-control"></div>
                <div class="col-md-6 mb-2"><label>C</label><input type="text" name="pilihan_c" class="form-control"></div>
                <div class="col-md-6 mb-2"><label>D</label><input type="text" name="pilihan_d" class="form-control"></div>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Jawaban Benar</label>
            <input type="text" name="jawaban_benar" id="jawaban_benar" class="form-control" placeholder="A / B / C / D / Benar / Salah" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Poin</label>
            <input type="number" name="poin" class="form-control" value="10" required>
        </div>
        
        <button type="submit" class="btn-edu-primary"><i class="fas fa-plus me-1"></i> Tambah Soal</button>
    </form>
</div>


<script>
document.getElementById('tipe_soal').addEventListener('change', function() {
    const pilihanContainer = document.getElementById('pilihan_container');
    const jawabanInput = document.getElementById('jawaban_benar');
    
    if (this.value === 'pilihan_ganda') {
        pilihanContainer.style.display = 'block';
        jawabanInput.placeholder = 'A / B / C / D';
    } else if (this.value === 'benar_salah') {
        pilihanContainer.style.display = 'none';
        jawabanInput.placeholder = 'Benar / Salah';
    } else if (this.value === 'essay') {
        pilihanContainer.style.display = 'none';
        jawabanInput.placeholder = 'Jawaban essay';
    } else {
        pilihanContainer.style.display = 'none';
        jawabanInput.placeholder = 'Pilih tipe terlebih dahulu';
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/kuis/soal.blade.php ENDPATH**/ ?>