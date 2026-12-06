
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
</head>
<body>
    <h1>Registrasi Masyarakat</h1>

    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.process')); ?>">
        <?php echo csrf_field(); ?>

        <div>
            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="<?php echo e(old('nik')); ?>"
                maxlength="16"
                required
            >
        </div>

        <div>
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_masyarakat"
                value="<?php echo e(old('nama_masyarakat')); ?>"
                required
            >
        </div>

        <div>
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?php echo e(old('username')); ?>"
                required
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

        <div>
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                required
            >
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>
        Sudah memiliki akun?
        <a href="<?php echo e(route('login')); ?>">Login</a>
    </p>
</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/auth/register.blade.php ENDPATH**/ ?>