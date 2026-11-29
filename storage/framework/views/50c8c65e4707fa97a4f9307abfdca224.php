

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold" style="color: #455A64;">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
        </h4>
        <p class="text-muted">Ringkasan data sistem E-Learning SMKN 1 Kota Jambi</p>
    </div>
</div>


<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-primary bg-opacity-10">
            <i class="fas fa-chalkboard-teacher fa-2x text-primary mb-2"></i>
            <h3 class="fw-bold text-primary"><?php echo e($totalGuru); ?></h3>
            <small class="text-muted">Total Guru</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-success bg-opacity-10">
            <i class="fas fa-user-graduate fa-2x text-success mb-2"></i>
            <h3 class="fw-bold text-success"><?php echo e($totalSiswa); ?></h3>
            <small class="text-muted">Total Siswa</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-info bg-opacity-10">
            <i class="fas fa-door-open fa-2x text-info mb-2"></i>
            <h3 class="fw-bold text-info"><?php echo e($totalKelas); ?></h3>
            <small class="text-muted">Total Kelas</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-warning bg-opacity-10">
            <i class="fas fa-question-circle fa-2x text-warning mb-2"></i>
            <h3 class="fw-bold text-warning"><?php echo e($totalKuis); ?></h3>
            <small class="text-muted">Total Kuis</small>
        </div>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3" style="color: #455A64;">
                <i class="fas fa-history me-2"></i>Aktivitas Terbaru
            </h5>
            <div style="max-height: 350px; overflow-y: auto;">
                <?php $__empty_1 = true; $__currentLoopData = $logs->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-secondary me-2"><?php echo e($log->role); ?></span>
                        <small class="text-muted flex-grow-1"><?php echo e($log->deskripsi); ?></small>
                        <small class="text-muted"><?php echo e($log->created_at->diffForHumans()); ?></small>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted text-center mb-0">Belum ada aktivitas</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3" style="color: #455A64;">
                <i class="fas fa-chart-bar me-2"></i>Statistik Pengguna
            </h5>
            <canvas id="userChart" height="250"></canvas>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('userChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Guru', 'Siswa', 'Kelas', 'Kuis'],
            datasets: [{
                label: 'Jumlah',
                data: [<?php echo e($totalGuru); ?>, <?php echo e($totalSiswa); ?>, <?php echo e($totalKelas); ?>, <?php echo e($totalKuis); ?>],
                backgroundColor: ['#1a73e8', '#0f9d58', '#f4b400', '#db4437']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>