<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$search_result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_unik'] ?? '');
    if (empty($kode)) {
        $error = "Masukkan kode unik laporan atau NIK pelapor.";
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                l.*, d.nama_desa, b.nama_bencana, s.nama_sekolah,
                p.nama_petugas as verifikator_nama
            FROM laporan l
            JOIN desa d ON l.id_desa = d.id_desa
            JOIN bencana b ON l.id_bencana = b.id_bencana
            LEFT JOIN sekolah s ON l.id_sekolah = s.id_sekolah
            LEFT JOIN petugas p ON l.id_petugas_verifikator = p.id_petugas
            WHERE l.kode_laporan = :kode
            LIMIT 1
        ");
        $stmt->execute(['kode' => $kode]);
        $search_result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$search_result) {
            $error = "Laporan dengan kode tersebut tidak ditemukan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Laporan - SIPB</title>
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
                <?php if (isset($_SESSION['role'])): ?>
                    <span class="text-emerald-400 mr-3">Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
                    <a href="dashboard.php" class="text-white hover:underline font-medium mr-3">Dashboard</a>
                    <a href="../proses/proses-logout.php" class="text-red-400 hover:underline">Keluar</a>
                <?php else: ?>
                    <a href="../auth/login.php" class="text-amber-400 hover:underline font-medium">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-40 border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <a href="../../index.php" class="text-slate-900 hover:text-red-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-red-600"></i> Cek Status Laporan Bencana
            </h1>
            <p class="text-slate-600 text-sm mb-6">Masukkan kode unik laporan yang Anda terima saat mengirimkan laporan untuk melacak status dan perkembangannya secara transparan.</p>

            <?php if (!empty($error)): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="cek-status.php" class="space-y-4 mb-8">
                <div>
                    <label for="kode_unik" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kode Unik Laporan *</label>
                    <div class="flex gap-2">
                        <input type="text" id="kode_unik" name="kode_unik" required placeholder="Contoh: LPR-20261118-XXXXXX"
                               value="<?= htmlspecialchars($_POST['kode_unik'] ?? '') ?>"
                               class="flex-1 px-4 py-3 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 font-mono">
                        <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                            <i class="fa-solid fa-search mr-2"></i> Lacak
                        </button>
                    </div>
                </div>
            </form>

            <?php if ($search_result): ?>
                <div class="border border-slate-200 rounded-2xl p-6 bg-slate-50 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b pb-4">
                        <div>
                            <span class="text-xs font-mono text-slate-500">Kode: <?= htmlspecialchars($search_result['kode_laporan']) ?></span>
                            <h2 class="text-lg font-bold text-slate-900"><?= htmlspecialchars($search_result['nama_bencana']) ?> - <?= htmlspecialchars($search_result['nama_desa']) ?></h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <?= htmlspecialchars($search_result['status_laporan']) ?>
                        </span>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Waktu Kejadian</p>
                            <p class="text-slate-700"><?= date('d F Y, H:i', strtotime($search_result['waktu_kejadian'])) ?> WIB</p>
                        </div>
                        <?php if ($search_result['nama_sekolah']): ?>
                        <div>
                            <p class="text-xs text-slate-400 uppercase font-bold">Sekolah (MBG)</p>
                            <p class="text-slate-700"><?= htmlspecialchars($search_result['nama_sekolah']) ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="md:col-span-2">
                            <p class="text-xs text-slate-400 uppercase font-bold">Deskripsi Kejadian</p>
                            <p class="text-slate-700 mt-1"><?= nl2br(htmlspecialchars($search_result['deskripsi'])) ?></p>
                        </div>
                    </div>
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