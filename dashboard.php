<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warga') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_pengguna = $_SESSION['nama'];

// Ambil laporan milik masyarakat
$stmt = $pdo->prepare("
    SELECT 
        l.kode_laporan, l.waktu_kejadian, l.deskripsi, l.status_laporan, 
        r.status_laporan as riwayat_status, 
        d.nama_desa, b.nama_bencana
    FROM laporan l
    JOIN desa d ON l.id_desa = d.id_desa
    JOIN bencana b ON l.id_bencana = b.id_bencana
    LEFT JOIN riwayat_status_laporan r ON l.id_laporan = r.id_laporan AND r.status_laporan = l.status_laporan
    WHERE l.id_masyarakat = :user_id
    ORDER BY l.waktu_kejadian DESC
");
$stmt->execute(['user_id' => $user_id]);
$laporan_saya = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil informasi publik terbaru (untuk dashboard)
$stmt_pub = $pdo->query("SELECT * FROM pengumuman ORDER BY created_at DESC LIMIT 3");
$pengumuman_terbaru = $stmt_pub->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'slate': {
                            950: '#0f172a',
                            900: '#13203d',
                            800: '#1e293b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 min-h-screen font-sans">
    <!-- Top Bar -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span><i class="fa-solid fa-phone-volume text-red-400 mr-1"></i> Call Center Darurat: <strong class="text-white">112</strong></span>
            </div>
            <div>
                <span class="text-emerald-400 mr-3">Halo, <strong><?= htmlspecialchars($nama_pengguna) ?></strong></span>
                <a href="dashboard.php" class="text-white hover:underline font-medium mr-3">Dashboard</a>
                <a href="../proses/proses-logout.php" class="text-red-400 hover:underline">Keluar</a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-40 border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <a href="index.php" class="text-slate-900 hover:text-red-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Beranda Publik
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-list-check text-red-600"></i> Laporan Saya
        </h1>

        <!-- Ringkasan Status -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 text-center">
                <p class="text-xs text-slate-500">Total Laporan</p>
                <p class="text-3xl font-extrabold text-slate-900"><?= count($laporan_saya) ?></p>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 text-center">
                <p class="text-xs text-slate-500">Laporan Aktif</p>
                <p class="text-3xl font-extrabold text-amber-600"><?= count(array_filter($laporan_saya, fn($l) => in_array($l['status_laporan'], ['Menunggu Verifikasi', 'Terverifikasi', 'Sedang Ditangani']))) ?></p>
            </div>
        </div>

        <!-- Daftar Laporan -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Riwayat dan Status Laporan</h2>
            <?php if (empty($laporan_saya)): ?>
                <p class="text-slate-500 text-center py-8">Belum ada laporan yang Anda buat.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="border-b border-slate-200 text-slate-500 text-xs uppercase bg-slate-50">
                            <tr>
                                <th class="py-3 px-3">Kode</th>
                                <th class="py-3 px-3">Jenis & Lokasi</th>
                                <th class="py-3 px-3">Waktu Kejadian</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($laporan_saya as $l): 
                                $status_class = match($l['status_laporan']) {
                                    'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
                                    'Terverifikasi' => 'bg-emerald-100 text-emerald-800',
                                    'Sedang Ditangani' => 'bg-blue-100 text-blue-800',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-3 text-xs font-mono text-slate-600"><?= htmlspecialchars($l['kode_laporan']) ?></td>
                                    <td class="py-3.5 px-3 text-xs font-semibold text-slate-900"><?= htmlspecialchars($l['nama_bencana']) ?> - <?= htmlspecialchars($l['nama_desa']) ?></td>
                                    <td class="py-3.5 px-3 text-xs text-slate-500 whitespace-nowrap"><?= date('d M Y, H:i', strtotime($l['waktu_kejadian'])) ?></td>
                                    <td class="py-3.5 px-3">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold <?= $status_class ?>">
                                            <?= htmlspecialchars($l['status_laporan']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3 text-sm space-y-1">
                                        <a href="detail-laporan.php?id=<?= $l['id_laporan'] ?>" class="text-red-600 hover:text-red-800 text-xs block">Lihat Detail</a>
                                        <?php if (in_array($l['status_laporan'], ['Menunggu Verifikasi', 'Terverifikasi', 'Sedang Ditangani'])): ?>
                                            <a href="proses/proses-update-laporan.php?id=<?= $l['id_laporan'] ?>" class="text-blue-600 hover:text-blue-800 text-xs block">Update Status/Info</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-6 text-center mt-12">
        <p>SIPB — Sistem Informasi Pelaporan Bencana | © 2026 Kelompok 4 - RPL</p>
    </footer>
</body>
</html>