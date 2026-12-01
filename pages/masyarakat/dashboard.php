<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];

// Ambil statistik laporan milik user
$stmt_stats = $pdo->prepare("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status_verifikasi = 'Menunggu Verifikasi' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status_verifikasi = 'Disetujui' THEN 1 ELSE 0 END) AS disetujui,
        SUM(CASE WHEN status_verifikasi = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak
    FROM laporan WHERE id_masyarakat = :id
");
$stmt_stats->execute(['id' => $id_masyarakat]);
$stats = $stmt_stats->fetch();

// Ambil daftar laporan milik user
$stmt_laporan = $pdo->prepare("
    SELECT l.*, jb.nama_bencana, dw.nama_desa 
    FROM laporan l
    JOIN jenis_bencana jb ON l.id_jenis_bencana = jb.id_jenis_bencana
    JOIN desa_wilayah dw ON l.id_desa = dw.id_desa
    WHERE l.id_masyarakat = :id
    ORDER BY l.id_laporan DESC
    LIMIT 5
");
$stmt_laporan->execute(['id' => $id_masyarakat]);
$laporan_list = $stmt_laporan->fetchAll();

// Ambil notifikasi user
$stmt_notif = $pdo->prepare("
    SELECT * FROM notifikasi 
    WHERE id_masyarakat = :id 
    ORDER BY id_notifikasi DESC 
    LIMIT 5
");
$stmt_notif->execute(['id' => $id_masyarakat]);
$notif_list = $stmt_notif->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <!-- Navbar -->
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="dashboard.php" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Dashboard Warga</span>
                    <span class="block text-xs text-slate-500">SIPB Portal Masyarakat</span>
                </div>
            </a>
            <div class="flex items-center gap-4">
                <a href="../../index.php" class="text-sm font-semibold text-slate-600 hover:text-red-600 transition">Beranda</a>
                <span class="text-sm font-semibold text-slate-700">Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
                <a href="buat-laporan.php" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-bold shadow-md transition">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Lapor
                </a>
                <a href="../../proses/proses-logout.php" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket text-lg"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8 space-y-8">
        
        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Total Laporan</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 mt-1"><?= $stats['total'] ?? 0 ?></h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Menunggu Verifikasi</p>
                    <h3 class="text-3xl font-extrabold text-amber-600 mt-1"><?= $stats['menunggu'] ?? 0 ?></h3>
                </div>
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Disetujui</p>
                    <h3 class="text-3xl font-extrabold text-emerald-600 mt-1"><?= $stats['disetujui'] ?? 0 ?></h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-check"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Ditolak</p>
                    <h3 class="text-3xl font-extrabold text-red-600 mt-1"><?= $stats['ditolak'] ?? 0 ?></h3>
                </div>
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>
        </div>

        <!-- Bagian Grid Utama -->
        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Laporan Saya (Kiri) -->
            <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-red-600"></i> Laporan Saya Terkini 
                    </h2>
                    <a href="laporan.php" class="text-xs font-bold text-red-600 hover:underline">Lihat Semua</a>
                </div>

                <?php if (empty($laporan_list)): ?>
                    <div class="text-center py-12 text-slate-400">
                        <i class="fa-solid fa-folder-open text-4xl mb-3"></i>
                        <p class="text-sm font-semibold">Belum ada laporan yang Anda buat.</p>
                        <a href="buat-laporan.php" class="inline-block mt-4 px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-bold">Buat Laporan Sekarang</a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-xs text-slate-400 uppercase bg-slate-50">
                                    <th class="py-3 px-3">Kode / Waktu</th>
                                    <th class="py-3 px-3">Bencana</th>
                                    <th class="py-3 px-3">Lokasi</th>
                                    <th class="py-3 px-3">Status Verifikasi</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach($laporan_list as $lap): ?>
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="py-3.5 px-3">
                                            <span class="font-bold text-slate-900 block text-xs"><?= htmlspecialchars($lap['kode_unik']) ?></span>
                                            <span class="text-[11px] text-slate-400"><?= $lap['tanggal_laporan'] ?></span>
                                        </td>
                                        <td class="py-3.5 px-3 font-semibold text-slate-800"><?= htmlspecialchars($lap['nama_bencana']) ?></td>
                                        <td class="py-3.5 px-3 text-xs text-slate-600"><?= htmlspecialchars($lap['nama_desa']) ?></td>
                                        <td class="py-3.5 px-3">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold 
                                                <?= $lap['status_verifikasi'] == 'Disetujui' ? 'bg-emerald-100 text-emerald-800' : ($lap['status_verifikasi'] == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') ?>">
                                                <?= htmlspecialchars($lap['status_verifikasi']) ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-right">
                                            <a href="detail-laporan.php?id=<?= $lap['id_laporan'] ?>" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Notifikasi (Kanan) -->
            <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-bell text-amber-600"></i> Notifikasi
                    </h2>
                </div>

                <?php if (empty($notif_list)): ?>
                    <p class="text-xs text-slate-400 text-center py-6">Tidak ada notifikasi baru.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach($notif_list as $notif): ?>
                            <div class="p-3.5 rounded-xl border <?= $notif['status_dibaca'] ? 'bg-slate-50 border-slate-200' : 'bg-amber-50/50 border-amber-200' ?>">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-bold text-xs text-slate-900"><?= htmlspecialchars($notif['judul_notifikasi']) ?></h4>
                                    <span class="text-[10px] text-slate-400"><?= $notif['tanggal_notifikasi'] ?></span>
                                </div>
                                <p class="text-xs text-slate-600"><?= htmlspecialchars($notif['isi_notifikasi']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</body>
</html>