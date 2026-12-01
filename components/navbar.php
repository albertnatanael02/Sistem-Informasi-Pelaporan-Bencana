<?php
// navbar.php
$base_url = "/Sistem-Informasi-Pelaporan-Bencana"; // Sesuaikan jika perlu
?>
<!-- 1. TOP BAR -->
<div class="bg-slate-900 text-slate-300 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
        <div class="flex items-center gap-4">
            <span><i class="fa-solid fa-phone-volume text-red-400 mr-1"></i> Call Center: <strong class="text-white">112</strong></span>
        </div>
        <div>
            <?php if (isset($_SESSION['role'])): ?>
                <span class="text-emerald-400 mr-3">Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
                <a href="<?= $base_url ?>/pages/<?= $_SESSION['role'] ?>/dashboard.php" class="text-white hover:underline font-medium mr-3">Dashboard</a>
                <a href="<?= $base_url ?>/proses/proses-logout.php" class="text-red-400 hover:underline">Keluar</a>
            <?php else: ?>
                <a href="<?= $base_url ?>/pages/auth/login.php" class="text-slate-200 hover:text-white transition font-medium">
                    <i class="fa-solid fa-right-to-bracket text-amber-400"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- 2. NAVBAR UTAMA -->
<header class="bg-white shadow-sm sticky top-0 z-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <a href="<?= $base_url ?>/index.php" class="flex items-center gap-3">
            <div class="w-11 h-11 bg-red-600 rounded-xl flex items-center justify-center text-white shadow-md shadow-red-200">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <div>
                <span class="block text-xl font-extrabold tracking-tight text-slate-900 leading-none">SIPB</span>
                <span class="block text-xs text-slate-500 mt-1">Pelaporan Bencana</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
            <a href="<?= $base_url ?>/index.php" class="hover:text-red-600 transition">Beranda</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'masyarakat'): ?>
                <a href="<?= $base_url ?>/pages/masyarakat/dashboard.php" class="hover:text-red-600 transition">Dashboard</a>
                <a href="<?= $base_url ?>/pages/masyarakat/laporan.php" class="hover:text-red-600 transition">Laporan Saya</a>
                <a href="<?= $base_url ?>/pages/masyarakat/buat-laporan.php" class="hover:text-red-600 transition">Buat Laporan</a>
                <a href="<?= $base_url ?>/pages/masyarakat/profil.php" class="hover:text-red-600 transition">Profil</a>
            <?php endif; ?>
        </nav>

        <div class="flex items-center gap-3">
            <a href="<?= $base_url ?>/pages/masyarakat/buat-laporan.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-bold shadow-md shadow-red-200 transition">
                <i class="fa-solid fa-bullhorn"></i> Lapor Bencana
            </a>
        </div>
    </div>
</header>