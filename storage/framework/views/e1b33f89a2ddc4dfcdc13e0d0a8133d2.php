

<?php $__env->startSection('title', 'Check-in Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="text-center">
        <h4 class="fw-bold mb-3" style="color: #455A64;">
            <i class="fas fa-map-marker-alt me-2"></i>Check-in Kehadiran
        </h4>

        <div class="card-custom p-4" style="max-width: 500px; margin: 0 auto;">
            <h5><?php echo e($absensi->kelas->nama_kelas ?? 'Kelas'); ?></h5>
            <p class="text-muted">
                Tanggal: <?php echo e(\Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y')); ?> <br>
                Jam: <?php echo e(\Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i')); ?>

            </p>

            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if($sudahCheckin): ?>
                <div class="alert alert-success">✅ Anda sudah check-in.</div>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('siswa.absensi.store', $absensi->token_absensi)); ?>" id="checkinForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <p class="text-muted small">Lokasi Anda akan dicatat untuk validasi kehadiran.</p>
                    <button type="submit" class="btn-edu-primary mt-3" id="checkinBtn">
                        <i class="fas fa-check-circle me-1"></i> Check-in Sekarang
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.getElementById('checkinForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                e.target.submit();
            }, function(error) {
                alert('Lokasi tidak dapat diakses. Pastikan GPS aktif dan izinkan browser mengakses lokasi.');
            });
        } else {
            alert('Browser Anda tidak mendukung geolokasi.');
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/siswa/absensi/checkin.blade.php ENDPATH**/ ?>