<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warga') {
    header("Location: ../auth/login.php");
    exit;
}

$id_laporan = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($id_laporan <= 0) {
    header("Location: laporan.php");
    exit;
}

// Ambil detail laporan (pastikan milik user ini)
$stmt = $pdo->prepare("
    SELECT 
        l.*, 
        d.nama_desa, b.nama_bencana, s.nama_sekolah,
        p.nama_petugas as verifikator_nama,
        r.tingkat_keparahan, r.catatan_petugas
    FROM laporan l
    JOIN desa d ON l.id_desa = d.id_desa
    JOIN bencana b ON l.id_bencana = b.id_bencana
    LEFT JOIN sekolah s ON l.id_sekolah = s.id_sekolah
    LEFT JOIN petugas p ON l.id_petugas_verifikator = p.id_petugas
    LEFT JOIN penanganan_laporan r ON l.id_laporan = r.id_laporan
    WHERE l.id_laporan = :id AND l.id_masyarakat = :user_id
");
$stmt->execute(['id' => $id_laporan, 'user_id' => $user_id]);
$laporan = $stmt->fetch();

if (!$laporan) {
    header("Location: laporan.php");
    exit;
}

// Ambil riwayat status
$stmt_hist = $pdo->prepare("SELECT * FROM riwayat_status_laporan WHERE id_laporan = :id ORDER BY tanggal_perubahan DESC, waktu_perubahan DESC");
$stmt_hist->execute(['id' => $id_laporan]);
$riwayat = $stmt_hist->fetchAll();

// Ambil foto laporan
$stmt_foto = $pdo->prepare("SELECT path_foto FROM foto_laporan WHERE id_laporan = :id");
$stmt_foto->execute(['id' => $id_laporan]);
$fotos = $stmt_foto->fetchAll(PDO::FETCH_COLUMN);

// Ambil update dari masyarakat
$stmt_upd = $pdo->prepare("SELECT * FROM update_laporan WHERE id_laporan = :id ORDER BY tanggal_update DESC");
$stmt_upd->execute(['id' => $id_laporan]);
$updates = $stmt_upd->fetchAll();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - SIPB</title>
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
                <span class="text-emerald-400 mr-3">Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
                <a href="dashboard.php" class="text-white hover:underline font-medium mr-3">Dashboard</a>
                <a href="../proses/proses-logout.php" class="text-red-400 hover:underline">Keluar</a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-40 border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <a href="laporan.php" class="text-slate-900 hover:text-red-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Laporan
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="space-y-6">
            <!-- Ringkasan Status -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-file-contract text-red-600"></i> Detail Laporan
                        </h1>
                        <p class="text-slate-500 font-mono text-xs mt-1">Kode: <?= htmlspecialchars($laporan['kode_laporan']) ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-3.5 py-1.5 rounded-full text-sm font-bold bg-amber-100 text-amber-800">
                            <?= htmlspecialchars($laporan['status_laporan']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Detail Laporan -->
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
                    <h2 class="text-sm font-bold text-slate-700 uppercase mb-4 border-b pb-2">Informasi Kejadian</h2>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-[11px] text-slate-400 uppercase font-bold">Jenis Bencana</dt>
                            <dd class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($laporan['nama_bencana']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-400 uppercase font-bold">Wilayah / Desa</dt>
                            <dd class="text-sm text-slate-800"><?= htmlspecialchars($laporan['nama_desa']) ?></dd>
                        </div>
                        <?php if ($laporan['nama_sekolah']): ?>
                        <div>
                            <dt class="text-[11px] text-slate-400 uppercase font-bold">Sekolah (MBG)</dt>
                            <dd class="text-sm text-slate-800"><?= htmlspecialchars($laporan['nama_sekolah']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <div>
                            <dt class="text-[11px] text-slate-400 uppercase font-bold">Waktu Kejadian</dt>
                            <dd class="text-sm text-slate-800"><?= date('d F Y, H:i', strtotime($laporan['waktu_kejadian'])) ?> WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-400 uppercase font-bold">Deskripsi</dt>
                            <dd class="text-sm text-slate-600 leading-relaxed"><?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?></dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
                    <h2 class="text-sm font-bold text-slate-700 uppercase mb-4 border-b pb-2">Foto Bukti</h2>
                    <?php if (empty($fotos)): ?>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-8 text-center text-slate-400">
                            <i class="fa-solid fa-image text-3xl mb-2"></i>
                            <p class="text-xs">Tidak ada foto bukti terlampir.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-2 gap-3">
                            <?php foreach ($fotos as $f): ?>
                                <a href="../uploads/laporan/<?= $f ?>" target="_blank" class="block aspect-square rounded-xl border border-slate-200 overflow-hidden hover:opacity-80 transition">
                                    <img src="../uploads/laporan/<?= $f ?>" class="w-full h-full object-cover">
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Respon Petugas & Penanganan -->
            <?php if ($laporan['status_laporan'] !== 'Menunggu Verifikasi'): ?>
            <div class="bg-emerald-50 rounded-2xl shadow-md border border-emerald-200 p-6">
                <h2 class="text-sm font-bold text-emerald-800 uppercase mb-4 border-b border-emerald-200 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-shield-check"></i> Respon & Penanganan Petugas
                </h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-[11px] text-emerald-600 uppercase font-bold">Petugas Verifikator</dt>
                        <dd class="text-sm font-semibold text-emerald-950"><?= htmlspecialchars($laporan['verifikator_nama'] ?? 'Sistem') ?></dd>
                    </div>
                    <div>
                        <dt class="text-[11px] text-emerald-600 uppercase font-bold">Tingkat Keparahan / Prioritas</dt>
                        <dd class="text-sm font-bold text-red-600"><?= htmlspecialchars($laporan['tingkat_keparahan'] ?? 'Belum Ditentukan') ?></dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-[11px] text-emerald-600 uppercase font-bold">Catatan Tindakan Penanganan</dt>
                        <dd class="text-sm text-emerald-900 bg-white/50 p-3 rounded-lg mt-1 border border-emerald-100">
                            <?= nl2br(htmlspecialchars($laporan['catatan_petugas'] ?? 'Petugas sedang menyiapkan penanganan di lapangan.')) ?>
                        </dd>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Riwayat Status & Update Masyarakat -->
            <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-slate-400"></i> Alur Laporan & Update Masyarakat
                    </h2>
                </div>
                <div class="p-6">
                    <div class="relative space-y-6 before:absolute before:inset-0 before:ml-5 before:-translate-x-px before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-300 before:to-transparent">
                        <!-- Iterasi Riwayat -->
                        <?php foreach ($riwayat as $r): ?>
                        <div class="relative flex items-center justify-between md:justify-start md:odd:flex-row-reverse group is-active">
                            <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-200 text-slate-500 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                <i class="fa-solid fa-circle-check text-xs"></i>
                            </div>
                            <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-slate-200 bg-white shadow-sm">
                                <div class="flex items-center justify-between space-x-2 mb-1">
                                    <div class="font-bold text-slate-900 text-sm">Status: <?= htmlspecialchars($r['status_laporan']) ?></div>
                                    <time class="font-mono text-[10px] text-slate-400"><?= date('d/m/Y H:i', strtotime($r['tanggal_perubahan'] . ' ' . $r['waktu_perubahan'])) ?></time>
                                </div>
                                <div class="text-slate-500 text-xs">Laporan berada pada tahap <?= htmlspecialchars($r['status_laporan']) ?>.</div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Tombol Update (Jika Aktif) -->
                <?php if (in_array($laporan['status_laporan'], ['Menunggu Verifikasi', 'Terverifikasi', 'Sedang Ditangani'])): ?>
                <div class="p-6 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="tambah-update.php?id=<?= $laporan['id_laporan'] ?>" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition">
                        <i class="fa-solid fa-plus-circle"></i> Berikan Update Informasi Terbaru
                    </a>
                    <p class="text-[10px] text-slate-400 mt-2">Masyarakat dapat menambahkan foto atau deskripsi baru jika ada perkembangan di lapangan.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-6 text-center mt-12">
        <p>SIPB — Sistem Informasi Pelaporan Bencana | © 2026 Kelompok 4 - RPL</p>
    </footer>
</body>
</html>