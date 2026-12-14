
<aside class="sidebar">

    <h1 class="logo">SIPB</h1>

    <p class="menu-title">MENU PETUGAS</p>

    <nav class="menu">

        <a href="<?php echo e(route('petugas.dashboard')); ?>"
           class="<?php echo e(request()->routeIs('petugas.dashboard') ? 'active' : ''); ?>">
            Dashboard Utama
        </a>

        <a href="<?php echo e(route('petugas.verifikasi')); ?>"
           class="<?php echo e(request()->routeIs('petugas.verifikasi*') ? 'active' : ''); ?>">
            Verifikasi Laporan
        </a>

        <a href="<?php echo e(route('petugas.penanganan')); ?>"
           class="<?php echo e(request()->routeIs('petugas.penanganan*') ? 'active' : ''); ?>">
            Status Penanganan
        </a>

        <a href="<?php echo e(route('petugas.koordinasi')); ?>"
           class="<?php echo e(request()->routeIs('petugas.koordinasi*') ? 'active' : ''); ?>">
            Koordinasi
        </a>

        <a href="<?php echo e(route('petugas.pengumuman')); ?>"
           class="<?php echo e(request()->routeIs('petugas.pengumuman*') ? 'active' : ''); ?>">
            Pengumuman Darurat
        </a>

    </nav>

    <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
        <?php echo csrf_field(); ?>
        <button type="submit" class="logout">Logout</button>
    </form>

</aside>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/partials/sidebar.blade.php ENDPATH**/ ?>