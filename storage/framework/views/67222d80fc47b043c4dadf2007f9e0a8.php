
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/register.css')); ?>">
</head>
<body>
    <div class="register-container">
        <h1>Registrasi Masyarakat</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.process')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="<?php echo e(old('nik')); ?>"
                maxlength="16"
                required
                placeholder="Nomor Induk Kehurangan"
            >
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_masyarakat"
                value="<?php echo e(old('nama_masyarakat')); ?>"
                required
                placeholder="Nama lengkap Anda"
            >
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input
                type="text"
                name="no_hp"
                value="<?php echo e(old('no_hp')); ?>"
                placeholder="Contoh: 081234567890"
            >
        </div>

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?php echo e(old('username')); ?>"
                required
                placeholder="Buat username"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                placeholder="Buat password"
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                required
                placeholder="Ulangi password"
            >
        </div>

        <button type="submit" class="btn-register">Daftar</button>
    </form>

    <p class="login-link">
        Sudah memiliki akun?
        <a href="<?php echo e(route('login')); ?>">Login</a>
    </p>
    </div>
</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/auth/register.blade.php ENDPATH**/ ?>