<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'EduGamify SMKN 1 Kota Jambi'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-abu: #455A64;
            --primary-biru: #1A73E8;
            --light-bg: #F5F7FA;
            --white: #FFFFFF;
            --dark-text: #2D2D2D;
        }
        
        * { font-family: 'Poppins', sans-serif; }
        
        body {
            background: var(--light-bg);
        }
        
        /* Navbar */
        .navbar-edu {
            background: linear-gradient(135deg, #455A64, #37474F);
            padding: 10px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-edu .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .navbar-edu .navbar-brand img {
            width: 35px;
            margin-right: 10px;
        }
        
        .navbar-edu .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
        }
        
        .navbar-edu .nav-link:hover {
            color: white !important;
        }
        
        /* Card */
        .card-custom {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-custom .card-header {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
            color: var(--primary-abu);
        }
        
        /* Button */
        .btn-edu-primary {
            background: var(--primary-abu);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-edu-primary:hover {
            background: var(--primary-biru);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26,115,232,0.3);
        }
        
        .btn-edu-outline {
            border: 2px solid var(--primary-biru);
            color: var(--primary-biru);
            background: white;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-edu-outline:hover {
            background: var(--primary-biru);
            color: white;
        }
        
        /* Badge */
        .badge-edu {
            background: var(--primary-biru);
            color: white;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        /* User info in navbar */
        .user-info {
            color: white;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-edu">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://smkn1kotajambi.sch.id/wp-content/uploads/2026/04/logo-baru.webp" alt="Logo SMKN 1" onerror="this.src='https://via.placeholder.com/35/white/455A64?text=S'">
                EduGamify SMKN 1
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <span class="user-info me-3">
                            <i class="fas fa-user-circle me-1"></i> <?php echo e(Auth::user()->name); ?>

                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-light btn-sm rounded-pill">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldContent('scripts'); ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/layouts/app.blade.php ENDPATH**/ ?>