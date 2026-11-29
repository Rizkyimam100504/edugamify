<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SMKN 1 Kota Jambi</title>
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
        .card {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(69,90,104,0.15);
            padding: 30px;
            width: 100%;
            max-width: 450px;
            border-top: 5px solid #455A64;
            margin: 15px;
        }
        .btn-primary {
            background: #455A64;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 600;
            width: 100%;
        }
        .btn-primary:hover { background: #1a73e8; }
        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 2px solid #e0e0e0;
        }
        .link { color: #1a73e8; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
    <div class="card">
        <h4 class="text-center fw-bold mb-2" style="color: #455A64;">🔑 Lupa Password</h4>
        <p class="text-center text-muted small mb-4">Masukkan email Anda, kami akan kirim link reset password.</p>

        <?php if(session('status')): ?>
            <div class="alert alert-success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.email')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@anda.com" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Link Reset</button>
        </form>
        <div class="text-center mt-3">
            <a href="<?php echo e(route('login')); ?>" class="link">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\edugamify\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>