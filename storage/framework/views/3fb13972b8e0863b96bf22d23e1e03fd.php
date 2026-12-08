<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - Lapor Bencana</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/masyarakat/notifikasi.css')); ?>">
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="/" class="brand">
                <div class="brand__icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <span class="brand__name">SIPB</span>
                    <span class="brand__tagline">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="/">Beranda</a>
                <a href="/#pengumuman">Pengumuman</a>
                <a href="/#laporan-terkini">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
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
                    <a href="<?php echo e(route('login')); ?>" class="btn btn--outline btn--sm">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Layout untuk Notifikasi -->
    <main class="layout">
        <h1>Notifikasi</h1>

        <section class="list" aria-label="Daftar notifikasi">
            <!-- Tabs Filter -->
            <div class="tabs" role="group" aria-label="Filter notifikasi">
                <button type="button" id="tabAll" class="tab" aria-pressed="true">Semua</button>
                <button type="button" id="tabUnread" class="tab" aria-pressed="false">Belum dibaca (<span id="count"><?php echo e($unreadCount); ?></span>)</button>
            </div>

            <?php if($notifikasis->isNotEmpty()): ?>
                <?php
                    $currentDate = null;
                ?>
                <?php $__currentLoopData = $notifikasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $notifDate = $notif->tanggal_notifikasi ? $notif->tanggal_notifikasi->format('d M') : 'Tidak diketahui';
                    ?>
                    <?php if($currentDate !== $notifDate): ?>
                        <h2 class="group-title"><?php echo e($notifDate === (now()->format('d M')) ? 'Hari Ini' : $notifDate); ?></h2>
                        <?php
                            $currentDate = $notifDate;
                        ?>
                    <?php endif; ?>

                    <?php
                        // Mapping jenis_notifikasi ke chip class
                        $chipMap = [
                            'penanganan' => 'chip-penanganan',
                            'verifikasi' => 'chip-verifikasi',
                            'diterima' => 'chip-diterima',
                            'ditolak' => 'chip-ditolak',
                            'selesai' => 'chip-selesai',
                        ];
                        $chipClass = $chipMap[$notif->jenis_notifikasi] ?? 'chip-default';
                        $chipLabel = ucfirst($notif->jenis_notifikasi ?? 'Info');
                        $timeDisplay = $notif->waktu_kirim ? $notif->waktu_kirim : '';
                    ?>

                    <button type="button" 
                        class="item <?php echo e(!$notif->status_dibaca ? 'item-unread' : ''); ?>" 
                        data-id="<?php echo e($notif->id_notifikasi); ?>" 
                        data-title="<?php echo e($notif->judul_notifikasi); ?>" 
                        data-chip="<?php echo e($notif->jenis_notifikasi ?? 'default'); ?>" 
                        data-time="<?php echo e($timeDisplay); ?>" 
                        data-details="<?php echo e($notif->isi_notifikasi); ?>"
                        <?php if($notif->jenis_notifikasi === 'ditolak'): ?>
                            data-reason="<?php echo e($notif->isi_notifikasi); ?>"
                        <?php endif; ?>
                    >
                        <span class="dot" aria-hidden="true"></span>
                        <span class="item-body">
                            <span class="item-row">
                                <span class="item-title"><?php echo e($notif->judul_notifikasi); ?></span>
                                <span class="chip <?php echo e($chipClass); ?>"><?php echo e($chipLabel); ?></span>
                            </span>
                            <span class="item-text"><?php echo e($notif->isi_notifikasi); ?></span>
                            <span class="item-time"><?php echo e($timeDisplay); ?></span>
                        </span>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p style="text-align:center; padding: 2rem; color: var(--slate-500);">Belum ada notifikasi.</p>
            <?php endif; ?>
        </section>

        <!-- Detail notifikasi terpilih -->
        <aside class="detail" id="detail" aria-label="Detail notifikasi">
            <button type="button" class="detail-close" aria-label="Tutup detail">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="chip chip-default" id="detail-chip"></span>
            <h3 class="detail-title" id="detail-title"></h3>
            <p class="detail-time" id="detail-time"></p>
            <p class="detail-text" id="detail-text"></p>
            <button type="button" class="btn btn--outline btn--sm">Lihat laporan</button>
        </aside>
    </main>

    <!-- Script JS -->
    <script src="<?php echo e(asset('assets/js/masyarakat/notifikasi.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
</body>
</html><?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/masyarakat/notifikasi/notifikasi.blade.php ENDPATH**/ ?>