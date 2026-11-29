<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SMKN 1 Kota Jambi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
    background: url('<?php echo e(asset('images/IMG_20260331_132945_846.jpg.jpeg')); ?>') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
        .register-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(69,90,104,0.15);
            padding: 30px;
            width: 100%;
            max-width: 480px;
            border-top: 5px solid #455A64;
            margin: 15px;
        }
        .register-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .register-header img {
            width: 65px;
            margin-bottom: 8px;
        }
        .register-header h4 {
            color: #455A64;
            font-weight: 700;
            font-size: 1.2rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 2px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #1a73e8;
        }
        .btn-register {
            background: linear-gradient(135deg, #455A64, #37474F);
            color: #fff;
            border-radius: 25px;
            padding: 12px;
            font-weight: 600;
            border: none;
            width: 100%;
        }
        .btn-register:hover {
            background: linear-gradient(135deg, #1a73e8, #1557b0);
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <img src="https://smkn1kotajambi.sch.id/wp-content/uploads/2026/04/logo-baru.webp" alt="Logo SMKN 1" onerror="this.src='https://via.placeholder.com/65x65/455A64/white?text=S'">
            <h4>Buat Akun Baru</h4>
            <p style="color:#666;font-size:0.85rem;">Daftar untuk mulai belajar</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-2">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
            </div>
            <div class="mb-2">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@anda.com" required>
            </div>
           <div class="mb-2">
    <label class="form-label fw-semibold small">Password</label>
    <div class="input-group">
        <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" required>
        <span class="input-group-text" onclick="togglePassword('password', 'eyeIcon1')" style="cursor: pointer;">
            <i class="fas fa-eye" id="eyeIcon1"></i>
        </span>
    </div>
</div>
            <div class="mb-2">
    <label class="form-label fw-semibold small">Konfirmasi Password</label>
    <div class="input-group">
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password" required>
        <span class="input-group-text" onclick="togglePassword('password_confirmation', 'eyeIcon2')" style="cursor: pointer;">
            <i class="fas fa-eye" id="eyeIcon2"></i>
        </span>
    </div>
</div>
            <button type="submit" class="btn btn-register mt-2">Daftar</button>
            <p class="text-center mt-3 mb-0">
                <small>Sudah punya akun? <a href="<?php echo e(route('login')); ?>" style="color:#1a73e8;text-decoration:none;font-weight:500;">Login</a></small>
            </p>
        </form>
    </div>
    <script>
    function togglePassword(inputId, iconId) {
        const pass = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            pass.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
</body>
</body>
</html><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/auth/register.blade.php ENDPATH**/ ?>