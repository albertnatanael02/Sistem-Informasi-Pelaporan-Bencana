
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pelaporan Bencana</title>
</head>
<body>
    <h1>Sistem Informasi Pelaporan Bencana</h1>
    <p>Selamat datang di Sistem Informasi Pelaporan Bencana.</p>

    <?php if(session('success')): ?>
        <p><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if(Auth::guard('masyarakat')->check()): ?>
        <p>Anda login sebagai Masyarakat.</p>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>

    <?php elseif(Auth::guard('admin')->check()): ?>
        <p>Anda login sebagai Admin.</p>
        <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard Admin</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>

    <?php elseif(Auth::guard('petugas')->check()): ?>
        <p>Anda login sebagai Petugas.</p>
        <a href="<?php echo e(route('petugas.dashboard')); ?>">Dashboard Petugas</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>

    <?php else: ?>
        <a href="<?php echo e(route('login')); ?>">Login</a>
        <br>
        <a href="<?php echo e(route('register')); ?>">Registrasi Masyarakat</a>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/public/home.blade.php ENDPATH**/ ?>