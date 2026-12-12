<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kasus Lengkap - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Riwayat Kasus -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/riwayat-kasus/riwayat.css')); ?>">
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="<?php echo e(route('home')); ?>" class="brand">
                <div class="brand__icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <span class="brand__name">SIPB</span>
                    <span class="brand__tagline">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="<?php echo e(route('home')); ?>">Beranda</a>
                <a href="<?php echo e(route('pengumuman.index')); ?>">Pengumuman</a>
                <a href="<?php echo e(route('riwayat.index')); ?>" class="active">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                <a href="<?php echo e(Auth::guard('masyarakat')->check() ? route('laporan.buat') : route('login')); ?>" class="btn btn--danger btn--sm">
                    <i class="fa-solid fa-bullhorn"></i> Lapor Bencana
                </a>

                <?php if(Auth::guard('masyarakat')->check()): ?>
                    <!-- Aktif jika Masyarakat berhasil Login -->
                    <div class="dropdown">
                        <!-- Mengganti Login menjadi button dengan Username pengguna -->
                        <button class="btn btn--outline btn--sm dropdown-toggle" onclick="toggleDropdown(event)">
                            <i class="fa-solid fa-user"></i> <?php echo e(Auth::guard('masyarakat')->user()->nama_masyarakat ?? Auth::guard('masyarakat')->user()->username); ?> <i class="fa-solid fa-chevron-down" style="margin-left: 0.25rem;"></i>
                        </button>
                        <div class="dropdown-menu" id="accountDropdown">
                            <a href="#" class="dropdown-item">
                                <i class="fa-solid fa-user"></i> Profil
                            </a>
                            <a href="<?php echo e(route('laporan.saya')); ?>" class="dropdown-item laporan-saya">
                                <i>Laporan Saya</i>
                            </a>
                            <a href="<?php echo e(route('notifikasi.index')); ?>" class="dropdown-item notifikasi">
                                <i>Notifikasi</i>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Di non aktifkan jika berhasil login -->
                    <a href="<?php echo e(route('login')); ?>" class="btn btn--outline btn--sm">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
    <!-- Tabel laporan -->
    <section id="laporan-terkini">
                <div class="card card--padded">
                    <div class="report-header">
                        <div>
                            <h2 class="card__title"><i class="fa-solid fa-list-check text-red-dark"></i> Laporan Terkini Terverifikasi</h2>
                        </div>
                    </div>

                    <div class="report-filter-wrapper">
                        <div class="search">
                            <input type="text" id="report-search" placeholder="Cari jenis bencana atau lokasi...">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        </div>
                        <div class="filter-select-wrap">
                            <select id="status-filter" class="filter-select">
                                <option value="">Semua Status</option>
                                <option value="Sedang Ditangani">Sedang Ditangani</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Waktu Lapor</th>
                                    <th>Jenis Bencana</th>
                                    <th>Lokasi / Sekolah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="report-table-body">
                                <!-- Data akan diisi oleh JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrapper" id="pagination">
                        <!-- Tombol pagination akan di-generate oleh JS -->
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Data riwayat kasus dari database (laporan disetujui, sedang ditangani/selesai) -->
    <script>
        window.riwayatData = <?php echo json_encode($riwayat, 15, 512) ?>;
    </script>
    <script src="<?php echo e(asset('assets/js/riwayat-kasus/riwayat.js')); ?>"></script>
    
</body>
</html><?php /**PATH C:\xampp\htdocs\admin_gabunganMasyarakat\Sistem-Informasi-Pelaporan-Bencana\resources\views/public/riwayat_kasus/riwayat-kasus.blade.php ENDPATH**/ ?>