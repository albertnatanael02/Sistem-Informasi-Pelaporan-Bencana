<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/masyarakat/buat-laporan.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/masyarakat/profil.css')); ?>">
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

    <!-- Notifikasi berhasil -->
    <p class="laporan-berhasil <?php echo e(session('success') ? 'is-visible' : ''); ?>">
        <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success') ?? ''); ?>

    </p>

    <?php if($errors->any()): ?>
        <div id="laporan-errors" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <main class="container" style="max-width: 800px; padding: 2rem; margin-top: 2rem;">
        <h1 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-id-card"></i> Profil Masyarakat</h1>

        <form id="form-profil" action="<?php echo e(route('profil.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-card" style="background: #fff; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="form-group">
                    <label class="form-label" for="nama_masyarakat">Nama Lengkap</label>
                    <input type="text" id="nama_masyarakat" name="nama_masyarakat" class="form-control" value="<?php echo e(old('nama_masyarakat', $masyarakat->nama_masyarakat ?? '')); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" class="form-control" value="<?php echo e(old('nik', $masyarakat->nik ?? '')); ?>" maxlength="16" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo e(old('username', $masyarakat->username ?? '')); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?php echo e(old('no_hp', $masyarakat->no_hp ?? '')); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="desa_id">Desa / Kelurahan</label>
                    <input type="text" id="desa_id" name="desa_id" class="form-control" value="<?php echo e($masyarakat->desa->nama_desa ?? 'Tidak ada'); ?>" readonly>
                </div>
            </div>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Ganti Kata Sandi</h3>

            <div class="form-card" style="background: #fff; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn--danger btn--lg">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </main>

    <!-- Script JS -->
    <script src="<?php echo e(asset('assets/js/masyarakat/profil.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
</body>
</html><?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/masyarakat/profil.blade.php ENDPATH**/ ?>