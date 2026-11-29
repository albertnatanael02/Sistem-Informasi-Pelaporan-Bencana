<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warga') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_pengguna = $_SESSION['nama'];

// Ambil seluruh laporan warga (milik user ini)
$stmt = $pdo->prepare("
    SELECT 
        l.id_laporan, l.kode_laporan, l.waktu_kejadian, l.deskripsi, 
        l.status_laporan, 
        d.nama_desa, b.nama_bencana,
        r.status_laporan as riwayat_terakhir
    FROM laporan l
    JOIN desa d ON l.id_desa = d.id_desa
    JOIN bencana b ON l.id_bencana = b.id_bencana
    LEFT JOIN riwayat_status_laporan r ON l.id_laporan = r.id_laporan
    WHERE l.id_masyarakat = :user_id
    ORDER BY l.created_at DESC
");
$stmt->execute(['user_id' => $user_id]);
$laporan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - SIPB</title>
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
            <a href="dashboard.php" class="text-slate-900 hover:text-red-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-list-check text-red-600"></i> Laporan Saya
        </h1>

        <?php if (empty($laporan_list)): ?>
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 text-center">
                <i class="fa-solid fa-file-lines text-4xl text-slate-300 mb-3"></i>
                <h2 class="text-lg font-bold text-slate-800">Belum Ada Laporan</h2>
                <p class="text-slate-500">Anda belum pernah membuat laporan. Klik tombol di bawah untuk melapor kejadian bencana terbaru.</p>
                <a href="buat-laporan.php" class="mt-4 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow-md transition">
                    <i class="fa-solid fa-bullhorn"></i> Buat Laporan Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="border-b border-slate-200 text-slate-500 text-xs uppercase bg-slate-50">
                        <tr>
                            <th class="py-3 px-3 rounded-tl-lg">Kode Laporan</th>
                            <th class="py-3 px-3">Jenis & Lokasi</th>
                            <th class="py-3 px-3">Waktu Kejadian</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($laporan_list as $l): 
                            $status_awal = match($l['status_laporan']) {
                                'Menunggu Verifikasi' => 'Amber',
                                'Terverifikasi' => 'Merah',
                                'Sedang Ditangani' => 'Biru',
                                default => 'Abu-abu',
                            };
                        ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-3 text-xs font-mono text-slate-600"><?= htmlspecialchars($l['kode_laporan']) ?></td>
                                <td class="py-3.5 px-3 font-semibold text-slate-900">
                                    <?= htmlspecialchars($l['nama_bencana']) ?> - <?= htmlspecialchars($l['nama_desa']) ?>
                                </td>
                                <td class="py-3.5 px-3 text-xs text-slate-500 whitespace-nowrap">
                                    <?= date('d M Y, H:i', strtotime($l['waktu_kejadian'])) ?>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                        <?= htmlspecialchars($l['status_laporan']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-sm space-y-1">
                                    <a href="detail-laporan.php?id=<?= $l['id_laporan'] ?>" class="text-red-600 hover:text-red-800 text-xs block">Lihat Detail</a>
                                    <?php if (in_array($l['status_laporan'], ['Menunggu Verifikasi', 'Terverifikasi', 'Sedang Ditangani'])): ?>
                                        <a href="proses/proses-update-laporan.php?id=<?= $l['id_laporan'] ?>" class="text-blue-600 hover:text-blue-800 text-xs block">Update</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-6 text-center mt-12">
        <p>SIPB — Sistem Informasi Pelaporan Bencana | © 2026 Kelompok 4 - RPL</p>
    </footer>
</body>
</html>