
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPB</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/login.css')); ?>">
</head>
<body>
    <div class="login-container">
        <h1>Login SIPB</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.process')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?php echo e(old('username')); ?>"
                required
                autofocus
                placeholder="Masukkan username"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                placeholder="Masukkan password"
            >
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <p class="register-link">
        Belum memiliki akun?
        <a href="<?php echo e(route('register')); ?>">Registrasi</a>
    </p>

    <a href="<?php echo e(route('home')); ?>" class="home-link">Kembali ke Homepage</a>
    </div>
</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\FINAL CODE\Sistem-Informasi-Pelaporan-Bencana\resources\views/auth/login.blade.php ENDPATH**/ ?>