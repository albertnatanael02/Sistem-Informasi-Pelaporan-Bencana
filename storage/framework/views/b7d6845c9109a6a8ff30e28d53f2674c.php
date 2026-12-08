
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPB</title>
</head>
<body>
    <h1>Login SIPB</h1>

    <?php if(session('success')): ?>
        <p><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.process')); ?>">
        <?php echo csrf_field(); ?>

        <div>
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?php echo e(old('username')); ?>"
                required
                autofocus
            >
        </div>

        <div>
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <button type="submit">Login</button>
    </form>

    <p>
        Belum memiliki akun?
        <a href="<?php echo e(route('register')); ?>">Registrasi</a>
    </p>

    <a href="<?php echo e(route('home')); ?>">Kembali ke Homepage</a>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\admin_gabunganMasyarakat\Sistem-Informasi-Pelaporan-Bencana\resources\views/auth/login.blade.php ENDPATH**/ ?>