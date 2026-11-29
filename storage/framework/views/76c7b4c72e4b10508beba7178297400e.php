

<?php $__env->startSection('title', 'Detail Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <h4 class="fw-bold mb-3" style="color: #455A64;">
        <i class="fas fa-clipboard-check me-2"></i>Detail Absensi
    </h4>

    <div class="card-custom p-3 mb-3">
        <p><strong>Kelas:</strong> <?php echo e($absensi->kelas->nama_kelas); ?> (<?php echo e($absensi->kelas->kode_kelas); ?>)</p>
        <p><strong>Tanggal:</strong> <?php echo e(\Carbon\Carbon::parse($absensi->tanggal_absensi)->format('d M Y')); ?></p>
        <p><strong>Jam:</strong> <?php echo e(\Carbon\Carbon::parse($absensi->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($absensi->jam_selesai)->format('H:i')); ?></p>
        <p><strong>Status:</strong> 
            <?php if($absensi->isDibuka()): ?>
                🟢 Dibuka
                <form method="POST" action="<?php echo e(route('guru.absensi.tutup', $absensi->id)); ?>" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill ms-2">Tutup</button>
                </form>
            <?php else: ?>
                🔴 Ditutup
            <?php endif; ?>
        </p>
        <p><strong>Link Absensi:</strong> 
            <a href="<?php echo e(route('siswa.absensi.checkin', $absensi->token_absensi)); ?>" target="_blank">
                <?php echo e(route('siswa.absensi.checkin', $absensi->token_absensi)); ?>

            </a>
        </p>
    </div>

    <h5 class="fw-bold" style="color: #455A64;">
        <i class="fas fa-users me-2"></i>Kehadiran Siswa
    </h5>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Waktu Check-in</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $absensi->kelas->siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $checkin = $absensi->absensiSiswa->where('siswa_id', $siswa->id)->first();
                    ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($siswa->name); ?></td>
                        <td>
                            <?php if($checkin): ?>
                                <span class="badge bg-success">✅ Hadir</span>
                            <?php else: ?>
                                <span class="badge bg-danger">❌ Alpha</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo e($checkin ? \Carbon\Carbon::parse($checkin->waktu_absensi)->format('H:i') : '-'); ?>

                        </td>
                        <td>
                            <?php if($checkin && $checkin->latitude): ?>
                                <a href="https://www.google.com/maps?q=<?php echo e($checkin->latitude); ?>,<?php echo e($checkin->longitude); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="fas fa-map-marker-alt me-1"></i> Lihat
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill mt-3">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.plain', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/guru/absensi/show.blade.php ENDPATH**/ ?>