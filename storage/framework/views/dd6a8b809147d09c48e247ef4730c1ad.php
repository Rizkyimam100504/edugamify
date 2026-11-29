

<?php $__env->startSection('title', 'Dashboard Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-chalkboard-teacher me-2"></i>Dashboard Guru
        </h4>
        <p class="text-muted">Selamat datang kembali, <?php echo e(Auth::user()->name); ?>!</p>
    </div>
</div>


<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-primary bg-opacity-10">
            <i class="fas fa-door-open fa-2x text-primary mb-2"></i>
            <h4 class="fw-bold text-primary"><?php echo e($kelasDiampu->count()); ?></h4>
            <small class="text-muted">Kelas Aktif</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-success bg-opacity-10">
            <i class="fas fa-users fa-2x text-success mb-2"></i>
            <h4 class="fw-bold text-success"><?php echo e($totalSiswa); ?></h4>
            <small class="text-muted">Total Siswa</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-info bg-opacity-10">
            <i class="fas fa-book fa-2x text-info mb-2"></i>
            <h4 class="fw-bold text-info"><?php echo e($totalMateri); ?></h4>
            <small class="text-muted">Materi</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-warning bg-opacity-10">
            <i class="fas fa-question-circle fa-2x text-warning mb-2"></i>
            <h4 class="fw-bold text-warning"><?php echo e($totalKuis); ?></h4>
            <small class="text-muted">Kuis</small>
        </div>
    </div>
</div>



<h5 class="fw-bold mt-4 mb-3" style="color: #455A64;">
    <i class="fas fa-graduation-cap me-2"></i>Kelas yang Diampu
</h5>

<?php $__empty_1 = true; $__currentLoopData = $kelasDiampu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-3 border-start border-primary border-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <h5 class="fw-bold mb-1"><?php echo e($kelas->nama_kelas); ?>

                    <span class="badge bg-primary ms-2"><?php echo e($kelas->kode_kelas); ?></span>
                </h5>
                <p class="text-muted small mb-2">Tahun Ajaran: <?php echo e($kelas->tahun_ajaran); ?></p>
                <p class="text-muted small"><?php echo e($kelas->deskripsi ?? 'Tidak ada deskripsi'); ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
                
                <a href="<?php echo e(route('guru.materi.create')); ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="fas fa-file-upload me-1"></i> Upload Materi
                </a>
                <a href="<?php echo e(route('guru.kuis.create')); ?>" class="btn btn-outline-success btn-sm rounded-pill">
                    <i class="fas fa-pencil-alt me-1"></i> Buat Kuis
                </a>

                
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-h"></i> Lainnya
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.tugas.create')); ?>"><i class="fas fa-tasks me-2"></i>Buat Tugas</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.absensi.create')); ?>"><i class="fas fa-clipboard-list me-2"></i>Buat Absensi</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('kelas.leaderboard', $kelas->id)); ?>"><i class="fas fa-trophy me-2"></i>Leaderboard</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.tugas.index')); ?>"><i class="fas fa-eye me-2"></i>Lihat Tugas</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.absensi.index')); ?>"><i class="fas fa-list me-2"></i>Semua Absensi</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.kelas.siswa', $kelas->id)); ?>"><i class="fas fa-users me-2"></i>Lihat Siswa</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.materi.index')); ?>"><i class="fas fa-book me-2"></i>Materi Saya</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('guru.kuis.index')); ?>"><i class="fas fa-question-circle me-2"></i>Kuis Saya</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
        <i class="fas fa-door-open fa-3x text-muted mb-3"></i>
        <p class="text-muted">Belum ada kelas yang diampu. Hubungi Admin untuk membuatkan kelas.</p>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>