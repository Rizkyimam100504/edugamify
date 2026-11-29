<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKN 1 Kota Jambi</title>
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
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(69,90,104,0.15);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            border-top: 5px solid #455A64;
            margin: 15px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-header img {
            width: 80px;
            margin-bottom: 10px;
        }
        .login-header h4 {
            color: #455A64;
            font-weight: 700;
            font-size: 1.2rem;
        }
        .login-header p {
            color: #666;
            font-size: 0.85rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 2px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 0.2rem rgba(26,115,232,0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #455A64, #37474F);
            color: #fff;
            border-radius: 25px;
            padding: 12px;
            font-weight: 600;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1a73e8, #1557b0);
            transform: translateY(-2px);
        }
        .link {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <img src="https://smkn1kotajambi.sch.id/wp-content/uploads/2026/04/logo-baru.webp" alt="Logo SMKN 1" onerror="this.src='https://via.placeholder.com/80x80/455A64/white?text=SMKN1'">
            <h4>E-Learning SMKN 1 Kota Jambi</h4>
            <p>Platform pembelajaran digital</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <small><?php echo e($errors->first()); ?></small>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:10px 0 0 10px;"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
            </div>
           <div class="mb-3">
    <label class="form-label fw-semibold">Password</label>
    <div class="input-group">
        <span class="input-group-text" style="border-radius:10px 0 0 10px;"><i class="fas fa-lock text-muted"></i></span>
        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
        <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer; border-radius:0 10px 10px 0;">
            <i class="fas fa-eye" id="eyeIcon"></i>
        </span>
    </div>
</div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><input type="checkbox" name="remember"> <small>Ingat saya</small></div>
                <a href="<?php echo e(route('password.request')); ?>" class="link"><small>Lupa Password?</small></a>
            </div>
            <button type="submit" class="btn btn-login">Masuk</button>
            <p class="text-center mt-3 mb-0">
                <small>Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="link">Daftar di sini</a></small>
            </p>
        </form>
    </div>
    <script>
    function togglePassword() {
        const pass = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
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
</html><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/auth/login.blade.php ENDPATH**/ ?>