<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_laporan = (int)($_GET['id'] ?? 0);
$id_masyarakat = $_SESSION['user_id'];

// Ambil detail laporan (REQ-43) - Pastikan milik user ini
$stmt = $pdo->prepare("
    SELECT l.*, jb.nama_bencana, dw.nama_desa, s.nama_sekolah 
    FROM laporan l
    JOIN jenis_bencana jb ON l.id_jenis_bencana = jb.id_jenis_bencana
    JOIN desa_wilayah dw ON l.id_desa = dw.id_desa
    LEFT JOIN sekolah s ON l.id_sekolah = s.id_sekolah
    WHERE l.id_laporan = :id AND l.id_masyarakat = :id_m
");
$stmt->execute(['id' => $id_laporan, 'id_m' => $id_masyarakat]);
$laporan = $stmt->fetch();

if (!$laporan) {
    header("Location: laporan.php");
    exit;
}

// Ambil Foto 
$stmt_foto = $pdo->prepare("SELECT * FROM foto_laporan WHERE id_laporan = :id");
$stmt_foto->execute(['id' => $id_laporan]);
$foto_list = $stmt_foto->fetchAll();

// Ambil Update Laporan 
$stmt_update = $pdo->prepare("
    SELECT ul.*, m.nama_masyarakat 
    FROM update_laporan ul
    JOIN masyarakat m ON ul.id_masyarakat = m.id_masyarakat
    WHERE ul.id_laporan = :id
    ORDER BY ul.id_update DESC
");
$stmt_update->execute(['id' => $id_laporan]);
$update_list = $stmt_update->fetchAll();

// Ambil Riwayat Status 
$stmt_riwayat = $pdo->prepare("
    SELECT rsl.*, p.nama_petugas 
    FROM riwayat_status_laporan rsl
    LEFT JOIN petugas p ON rsl.id_petugas = p.id_petugas
    WHERE rsl.id_laporan = :id
    ORDER BY rsl.id_riwayat ASC
");
$stmt_riwayat->execute(['id' => $id_laporan]);
$riwayat_list = $stmt_riwayat->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="../../index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Detail Laporan</span>
                    <span class="block text-xs text-slate-500">SIPB Portal Masyarakat</span>
                </div>
            </a>
            <div class="flex gap-3 text-sm font-semibold text-slate-600">
                <a href="../../index.php" class="hover:text-red-600">Beranda</a>
                <a href="laporan.php" class="hover:text-red-600">Laporan Saya</a>
                <a href="dashboard.php" class="hover:text-red-600">Dashboard</a>
                <a href="buat-laporan.php" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Laporkan
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        
        <!-- Header Status -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kode Laporan</p>
                    <h1 class="text-2xl font-extrabold text-slate-900"><?= htmlspecialchars($laporan['kode_unik']) ?></h1>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Status Verifikasi</p>
                    <?php 
                        $s_class = "bg-slate-200 text-slate-700";
                        if ($laporan['status_verifikasi'] == 'Menunggu Verifikasi') $s_class = "bg-amber-100 text-amber-800";
                        if ($laporan['status_verifikasi'] == 'Disetujui') $s_class = "bg-emerald-100 text-emerald-800";
                        if ($laporan['status_verifikasi'] == 'Ditolak') $s_class = "bg-red-100 text-red-800";
                    ?>
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold <?= $s_class ?>">
                        <i class="fa-solid fa-circle text-[6px] mr-1.5"></i> <?= htmlspecialchars($laporan['status_verifikasi']) ?>
                    </span>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 pt-5 border-t border-slate-100">
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase block mb-1">Jenis Bencana</label>
                    <p class="text-lg font-bold text-slate-800"><?= htmlspecialchars($laporan['nama_bencana']) ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase block mb-1">Lokasi</label>
                    <p class="font-semibold text-slate-800"><?= htmlspecialchars($laporan['nama_desa']) ?></p>
                    <p class="text-xs text-slate-500"><?= htmlspecialchars($laporan['alamat_lokasi']) ?></p>
                    <?php if($laporan['nama_sekolah']): ?>
                        <p class="text-xs font-semibold text-red-600 mt-1"><i class="fa-solid fa-school mr-1"></i> <?= htmlspecialchars($laporan['nama_sekolah']) ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-400 uppercase block mb-1">Waktu Kejadian</label>
                    <p class="font-semibold text-slate-800"><?= date('d M Y', strtotime($laporan['tanggal_kejadian'])) ?>, <?= $laporan['waktu_kejadian'] ?> WIB</p>
                </div>
            </div>
        </div>

        <!-- Deskripsi & Bukti Foto -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 space-y-6">
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase block mb-2">Deskripsi Kejadian</label>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-sm leading-relaxed">
                    <?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?>
                </div>
            </div>

            <?php if (!empty($foto_list)): ?>
            <div>
                <label class="text-xs font-bold text-slate-400 uppercase block mb-2">Bukti Foto (REQ-4)</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <?php foreach($foto_list as $foto): ?>
                        <div class="relative group">
                            <img src="<?= htmlspecialchars($foto['url_foto']) ?>" alt="Bukti" class="w-full h-40 object-cover rounded-lg border border-slate-200 cursor-zoom-in">
                            <div class="absolute inset-0 bg-black/50 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="<?= htmlspecialchars($foto['url_foto']) ?>" target="_blank" class="text-white font-bold text-sm px-4 py-2 bg-red-600 rounded-lg hover:bg-red-700">
                                    <i class="fa-solid fa-expand mr-1"></i> Perbesar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Riwayat Perkembangan  -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-5 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-red-600"></i> Riwayat Perkembangan & Update
            </h2>

            <div class="relative">
                <div class="absolute left-2 top-0 bottom-0 w-0.5 bg-slate-200"></div>
                <div class="space-y-5 pl-8">
                    <!-- Item 1: Laporan Diterima -->
                    <div class="relative pb-5">
                        <div class="absolute left-[-11px] top-0 w-4 h-4 rounded-full bg-blue-500 border-2 border-white z-10"></div>
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                            <p class="text-xs font-bold text-blue-800 mb-1">Laporan Diterima Sistem</p>
                            <p class="text-sm text-slate-700"><?= $laporan['deskripsi'] ?></p>
                            <p class="text-[10px] text-slate-400 mt-2"><?= date('d M Y, H:i', strtotime($laporan['tanggal_laporan'] . ' ' . $laporan['waktu_laporan'])) ?> WIB</p>
                        </div>
                    </div>

                    <!-- Riwayat Status dari DB -->
                    <?php foreach($riwayat_list as $r): ?>
                        <div class="relative pb-5">
                            <div class="absolute left-[-11px] top-0 w-4 h-4 rounded-full bg-amber-500 border-2 border-white z-10"></div>
                            <div class="bg-amber-50 p-4 rounded-xl border border-amber-100">
                                <p class="text-xs font-bold text-amber-800 mb-1">Perubahan Status</p>
                                <p class="text-sm text-slate-700"><?= htmlspecialchars($r['status_lama'] ?? 'Baru') ?> → <strong><?= htmlspecialchars($r['status_baru']) ?></strong></p>
                                <?php if($r['keterangan']): ?>
                                    <p class="text-xs text-slate-600 mt-1"><?= htmlspecialchars($r['keterangan']) ?></p>
                                <?php endif; ?>
                                <p class="text-[10px] text-slate-400 mt-2"><?= date('d M Y, H:i', strtotime($r['tanggal_perubahan'] . ' ' . $r['waktu_perubahan'])) ?> WIB</p>
                                <?php if($r['nama_petugas']): ?>
                                    <p class="text-[10px] text-slate-500 mt-1">Oleh: <?= htmlspecialchars($r['nama_petugas']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Update dari Masyarakat  -->
                    <?php foreach($update_list as $up): ?>
                        <div class="relative pb-5">
                            <div class="absolute left-[-11px] top-0 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white z-10"></div>
                            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-100">
                                <p class="text-xs font-bold text-emerald-800 mb-1">Update dari Masyarakat</p>
                                <p class="text-sm text-slate-700"><?= nl2br(htmlspecialchars($up['deskripsi_update'])) ?></p>
                                <?php if($up['foto_update']): ?>
                                    <img src="<?= htmlspecialchars($up['foto_update']) ?>" alt="Update" class="mt-2 max-h-32 rounded-lg border border-emerald-200">
                                <?php endif; ?>
                                <p class="text-[10px] text-slate-400 mt-2"><?= date('d M Y, H:i', strtotime($up['tanggal_update'] . ' ' . $up['waktu_update'])) ?> WIB</p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- End marker -->
                    <div class="relative">
                        <div class="absolute left-[-11px] top-0 w-4 h-4 rounded-full bg-slate-300 border-2 border-white z-10"></div>
                        <div class="pt-2">
                            <p class="text-xs text-slate-400 italic">Selesai / Belum ada update baru</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Tambah Update (REQ-47) - Hanya jika status aktif -->
        <?php if ($laporan['status_verifikasi'] == 'Disetujui' && $laporan['status_penanganan'] != 'Selesai' && $laporan['status_penanganan'] != 'Ditutup'): ?>
        <div class="text-center">
            <a href="tambah-update.php?id=<?= $laporan['id_laporan'] ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition">
                <i class="fa-solid fa-plus"></i> Tambah Informasi / Update
            </a>
        </div>
        <?php elseif ($laporan['status_verifikasi'] == 'Ditolak'): ?>
        <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-center text-red-700 text-sm">
            <i class="fa-solid fa-ban mr-2"></i> Laporan ini ditolak. Anda tidak dapat menambahkan update.
        </div>
        <?php elseif ($laporan['status_penanganan'] == 'Selesai' || $laporan['status_penanganan'] == 'Ditutup'): ?>
        <div class="p-4 bg-slate-100 border border-slate-200 rounded-xl text-center text-slate-600 text-sm">
            <i class="fa-solid fa-lock mr-2"></i> Laporan sudah ditutup/selesai. Tidak bisa menambah update.
        </div>
        <?php else: ?>
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-center text-amber-800 text-sm">
            <i class="fa-solid fa-clock mr-2"></i> Laporan sedang <strong><?= htmlspecialchars($laporan['status_verifikasi']) ?></strong>. Tunggu verifikasi petugas untuk bisa update.
        </div>
        <?php endif; ?>

    </main>
</body>
</html>