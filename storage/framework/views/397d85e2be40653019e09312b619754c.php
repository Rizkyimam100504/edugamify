<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin - SMKN 1 Kota Jambi'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f5f7fa; overflow-x: hidden; }
        
        .admin-wrapper { display: flex; min-height: 100vh; }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a3a4a 0%, #0d2130 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header img {
            width: 60px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h5 {
            font-weight: 700;
            font-size: 1rem;
            margin: 0;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #0f9d58;
        }
        
        .sidebar-menu a i {
            width: 25px;
            margin-right: 10px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .topbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 15px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .topbar span {
            margin-right: 15px;
            font-weight: 500;
            color: #455A64;
        }

        @media (max-width: 768px) {
            .sidebar { width: 0; padding: 0; overflow: hidden; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="https://smkn1kotajambi.sch.id/wp-content/uploads/2026/04/logo-baru.webp" alt="Logo SMKN 1" onerror="this.src='https://via.placeholder.com/60/white/455A64?text=S'">
                <h5>EduGamify SMKN 1</h5>
                <small><?php echo e(Auth::user()->name); ?></small>
            </div>
            
            <div class="sidebar-menu">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo e(route('admin.guru')); ?>">
                    <i class="fas fa-chalkboard-teacher"></i> Data Guru
                </a>
                <a href="<?php echo e(route('admin.siswa')); ?>">
                    <i class="fas fa-user-graduate"></i> Data Siswa
                </a>
                <a href="<?php echo e(route('admin.kelas.create')); ?>">
                    <i class="fas fa-door-open"></i> Buat Kelas Baru
                </a>
                <a href="<?php echo e(route('admin.kelas.index')); ?>">
                    <i class="fas fa-list"></i> Lihat Semua Kelas
                </a>
                <hr style="border-color: rgba(255,255,255,0.1); margin: 15px 0;">
                <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;"><?php echo csrf_field(); ?></form>
            </div>
        </div>

        
        <div class="main-content">
            

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/layouts/admin.blade.php ENDPATH**/ ?>