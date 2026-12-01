<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];

// Laporan Saya - Tampilkan semua laporan milik user dengan pagination
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Hitung total laporan
$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM laporan WHERE id_masyarakat = :id");
$stmt_total->execute(['id' => $id_masyarakat]);
$total_laporan = $stmt_total->fetchColumn();
$total_pages = ceil($total_laporan / $per_page);

// Ambil laporan dengan pagination
$stmt = $pdo->prepare("
    SELECT l.*, jb.nama_bencana, dw.nama_desa 
    FROM laporan l
    JOIN jenis_bencana jb ON l.id_jenis_bencana = jb.id_jenis_bencana
    JOIN desa_wilayah dw ON l.id_desa = dw.id_desa
    WHERE l.id_masyarakat = :id
    ORDER BY l.id_laporan DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':id', $id_masyarakat, PDO::PARAM_INT);
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$laporan_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="../../index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Laporan Saya</span>
                    <span class="block text-xs text-slate-500">Dashboard Masyarakat</span>
                </div>
            </a>
            <div class="flex gap-3 text-sm font-semibold text-slate-600">
                <a href="../../index.php" class="hover:text-red-600">Beranda</a>
                <a href="dashboard.php" class="hover:text-red-600">Dashboard</a>
                <a href="buat-laporan.php" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Laporkan Bencana
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-red-600"></i> Daftar Laporan Anda
            </h1>
            <p class="text-xs text-slate-500 mb-6">Riwayat semua laporan yang pernah Anda kirimkan. (REQ-41, REQ-42, REQ-43)</p>

            <?php if (empty($laporan_list)): ?>
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                        <i class="fa-solid fa-file-alt text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-600 mb-2">Belum Ada Laporan</h3>
                    <p class="text-slate-400 text-sm mb-6">Anda belum pernah membuat laporan bencana.</p>
                    <a href="buat-laporan.php" class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition">
                        Buat Laporan Pertama
                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 text-xs uppercase bg-slate-50">
                                <th class="py-3 px-3">Kode Laporan</th>
                                <th class="py-3 px-3">Jenis Bencana</th>
                                <th class="py-3 px-3">Lokasi</th>
                                <th class="py-3 px-3">Waktu Diri</th>
                                <th class="py-3 px-3">Status Verifikasi</th>
                                <th class="py-3 px-3">Status Penanganan</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach($laporan_list as $lap): ?>
                                <?php 
                                    $status_verifikasi_class = $lap['status_verifikasi'] == 'Disetujui' ? 'bg-emerald-100 text-emerald-800' : ($lap['status_verifikasi'] == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800');
                                ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-3">
                                        <span class="font-bold text-slate-900 text-xs block"><?= htmlspecialchars($lap['kode_unik']) ?></span>
                                        <span class="text-[10px] text-slate-400"><?= $lap['tanggal_laporan'] ?> • <?= $lap['waktu_laporan'] ?></span>
                                    </td>
                                    <td class="py-3.5 px-3 font-semibold text-slate-800"><?= htmlspecialchars($lap['nama_bencana']) ?></td>
                                    <td class="py-3.5 px-3 text-xs text-slate-600"><?= htmlspecialchars($lap['nama_desa']) ?></td>
                                    <td class="py-3.5 px-3 text-xs text-slate-500"><?= htmlspecialchars($lap['alamat_lokasi']) ?></td>
                                    <td class="py-3.5 px-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold <?= $status_verifikasi_class ?>">
                                            <?= htmlspecialchars($lap['status_verifikasi']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <?php if ($lap['tingkat_keparahan']): ?>
                                            <span class="text-xs font-semibold text-slate-700"><?= htmlspecialchars($lap['tingkat_keparahan']) ?></span>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400">Belum Ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 px-3 text-right">
                                        <a href="detail-laporan.php?id=<?= $lap['id_laporan'] ?>" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg mr-2 transition">
                                            Detil
                                        </a>
                                        <?php if ($lap['status_verifikasi'] == 'Disetujui' && $lap['status_penanganan'] != 'Selesai' && $lap['status_penanganan'] != 'Ditutup'): ?>
                                            <a href="tambah-update.php?id=<?= $lap['id_laporan'] ?>" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg transition">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="mt-6 flex justify-center gap-2">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?= $i ?>" class="px-3.5 py-1.5 <?= $i == $page ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?> rounded-full text-xs font-semibold transition">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </main>
</body>
</html>