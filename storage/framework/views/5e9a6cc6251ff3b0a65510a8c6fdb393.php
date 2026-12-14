
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIPB</title>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/petugas.css')); ?>">
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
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

    <!-- Main Content -->
    <main class="content">

        <!-- Header -->
        <header class="header">
            <h2>Dashboard Petugas</h2>

            <p>
                Selamat datang,
                <strong><?php echo e($petugas->nama_petugas); ?></strong>
                di Sistem Informasi Pelaporan Bencana.
            </p>

            <div class="region">
                <strong>Wilayah Tugas:</strong>

                <?php echo e($wilayah?->nama_desa ?? 'Belum tersedia'); ?>,
                <?php echo e($wilayah?->kecamatan?->nama_kecamatan ?? 'Kecamatan belum tersedia'); ?>,
                <?php echo e($wilayah?->kecamatan?->kabupatenKota?->nama_kabupaten_kota ?? 'Kabupaten belum tersedia'); ?>

            </div>
        </header>

        <!-- Statistik -->
        <section class="stats">

            <div class="card">
                <p>Menunggu Verifikasi</p>
                <h3 class="orange"><?php echo e($stats['menunggu']); ?></h3>
            </div>

            <div class="card">
                <p>Sedang Ditangani</p>
                <h3 class="blue"><?php echo e($stats['diproses']); ?></h3>
            </div>

            <div class="card">
                <p>Selesai Bulan Ini</p>
                <h3 class="green"><?php echo e($stats['selesai']); ?></h3>
            </div>

            <div class="card">
                <p>Peringatan Aktif</p>
                <h3 class="red"><?php echo e($stats['darurat']); ?></h3>
            </div>

        </section>

        <!-- Peringatan Darurat -->
        <section class="alert">
            <h3>Peringatan Darurat</h3>

            <p class="alert-title">
                Keracunan MBG - SDN Lengkong 01
            </p>

            <p>
                Koordinasi dengan Puskesmas Bojongsoang dan BPBD.
                Distribusi MBG dihentikan sementara.
            </p>
        </section>

        <!-- Tabel Laporan -->
        <section class="table-box">

            <h3>Laporan Terbaru</h3>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Laporan</th>
                            <th>Judul</th>
                            <th>Jenis Bencana</th>
                            <th>Tingkat</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->kode); ?></td>
                                <td><?php echo e($item->judul); ?></td>
                                <td><?php echo e($item->jenis); ?></td>
                                <td><?php echo e($item->tingkat); ?></td>
                                <td><?php echo e($item->status); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</div>

</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/dashboard.blade.php ENDPATH**/ ?>