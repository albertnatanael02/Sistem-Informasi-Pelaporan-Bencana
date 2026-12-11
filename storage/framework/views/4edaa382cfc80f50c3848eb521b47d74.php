<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPB - Sistem Informasi Pelaporan dan Pengelolaan Bencana</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="assets/css/homepage.css">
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
                <a href="<?php echo e(route('home')); ?>" class="active">Beranda</a>
                <a href="<?php echo e(route('pengumuman.index')); ?>">Pengumuman</a>
                <a href="<?php echo e(route('riwayat.index')); ?>">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                <a href="<?php echo e(Auth::guard('masyarakat')->check() ? route('laporan.buat') : route('login')); ?>" class="btn btn--danger btn--sm">
                    <i class="fa-solid fa-bullhorn"></i> Lapor Bencana
                </a>

                <?php if(Auth::guard('masyarakat')->check()): ?>
                    <!-- Aktif jika Masyarakat berhasil Login -->
                    <div class="dropdown">
                        <!-- Mengganti Login menjadi button dengan Username pengguna  -->
                        <button class="btn btn--outline btn--sm dropdown-toggle" onclick="toggleDropdown(event)">
                            <i class="fa-solid fa-user"></i> <?php echo e(Auth::guard('masyarakat')->user()->nama_masyarakat ?? Auth::guard('masyarakat')->user()->username); ?> <i class="fa-solid fa-chevron-down" style="margin-left: 0.25rem;"></i>
                        </button>
                        <div class="dropdown-menu" id="accountDropdown">
                            <a href="<?php echo e(route('profil.index')); ?>" class="dropdown-item">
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
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                <?php endif; ?>
            </div>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__content">
                <div class="badge-live">
                    <span class="badge-live__dot"></span>
                    Tanggap Darurat 24 Jam — Tanpa Wajib Akun
                </div>
                <h1>Laporkan Kejadian Darurat &amp; Bencana di Sekitar Anda Secara Cepat.</h1>
                <p>
                    Platform resmi pelaporan bencana alam (banjir, longsor, kebakaran) maupun kejadian luar biasa seperti
                    <strong>Keracunan Makan Bergizi Gratis (MBG)</strong> di lingkungan sekolah.
                </p>
                <div class="hero__actions">
                    <a href="<?php echo e(Auth::guard('masyarakat')->check() ? route('laporan.buat') : route('login')); ?>" class="btn btn--danger btn--lg">
                        <i class="fa-solid fa-pen-to-square"></i> Buat Laporan Sekarang
                    </a>
                </div>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat__icon text-amber"><i class="fa-solid fa-truck-medical"></i></div>
                    <div class="stat__value">4</div>
                    <div class="stat__label">Kasus Sedang Ditangani</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-emerald"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat__value">28</div>
                    <div class="stat__label">Kasus Selesai Tertangani</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-red"><i class="fa-solid fa-bell"></i></div>
                    <div class="stat__value">2</div>
                    <div class="stat__label">Peringatan Darurat Aktif</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-sky"><i class="fa-solid fa-school"></i></div>
                    <div class="stat__value">5</div>
                    <div class="stat__label">Sekolah Terdaftar (MBG)</div>
                </div>
            </div>
        </div>
    </section>

    <!--KONTEN UTAMA -->
    <main class="container main">
        <div class="main__grid">

            <!-- Pengumuman -->
            <aside id="pengumuman">
                <div class="alert-panel">
                    <div class="alert-panel__header">
                        <h2 class="card__title card__title--amber"><i class="fa-solid fa-triangle-exclamation text-amber-dark"></i> Peringatan &amp; Pengumuman</h2>
                        <span class="chip-official">Resmi</span>
                    </div>

                    <div class="alert-list">
                        <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="alert-item">
                                <div class="alert-item__meta">
                                    <span class="tag <?php echo e($item['tag']); ?>"><?php echo e($item['tagText']); ?></span>
                                    <span class="muted"><?php echo e($item['waktu']); ?></span>
                                </div>
                                <h3><?php echo e($item['judul']); ?></h3>
                                <p><?php echo e($item['deskripsi']); ?></p>
                                <div class="alert-item__loc">
                                    <i class="fa-solid fa-location-dot <?php echo e($item['tag'] === 'tag--blue' ? 'text-blue' : 'text-red-dark'); ?>"></i> <?php echo e($item['lokasi']); ?>

                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="muted" style="text-align: center; padding: 1.5rem 0;">
                                Belum ada pengumuman. Pengumuman muncul dari laporan yang sudah disetujui dan sedang ditangani.
                            </p>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo e(route('pengumuman.index')); ?>" class="btn btn--amber btn--block btn--xs">Lihat Semua Pengumuman</a>
                </div>
            </aside>

            <!-- Tabel laporan -->
            <section id="laporan-terkini">
                <div class="card card--padded">
                    <div class="report-header">
                        <div>
                            <h2 class="card__title"><i class="fa-solid fa-list-check text-red-dark"></i> Laporan Terkini Terverifikasi</h2>
                        </div>
                        <a href="<?php echo e(route('riwayat.index')); ?>" class="link-more">
                            Riwayat Kasus Lengkap <i class="fa-solid fa-arrow-right"></i>
                        </a>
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
                            <tbody id="report-table-body" data-laporan="<?php echo e(json_encode($laporanTerkini)); ?>">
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

    <!-- 6. FOOTER -->
    <footer class="footer">
        <div class="container footer__inner">
            <div>
                <p class="footer__title">SIPB — Sistem Informasi Pelaporan dan Pengelolaan Bencana</p>
                <p>Data yang ditampilkan pada halaman publik telah melalui verifikasi petugas berwenang.</p>
            </div>
            <div class="footer__right">
                <p>&copy; 2026 Kelompok 4 - Rekayasa Perangkat Lunak.</p>
                <p class="footer__muted">Mendukung Pelaporan Bencana Umum &amp; Kasus MBG Sekolah.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/homepage.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\admin_gabunganMasyarakat\Sistem-Informasi-Pelaporan-Bencana\resources\views/public/homepage.blade.php ENDPATH**/ ?>