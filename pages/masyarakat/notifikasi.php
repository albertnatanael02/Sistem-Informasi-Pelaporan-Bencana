<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];

// Riwayat Notifikasi
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Hitung total
$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM notifikasi WHERE id_masyarakat = :id");
$stmt_total->execute(['id' => $id_masyarakat]);
$total = $stmt_total->fetchColumn();
$total_pages = ceil($total / $per_page);

// Ambil notifikasi
$stmt = $pdo->prepare("
    SELECT n.*, l.kode_unik 
    FROM notifikasi n
    LEFT JOIN laporan l ON n.id_laporan = l.id_laporan
    WHERE n.id_masyarakat = :id
    ORDER BY n.id_notifikasi DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':id', $id_masyarakat, PDO::PARAM_INT);
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$notifikasi_list = $stmt->fetchAll();

// Hitung jumlah tidak dibaca
$stmt_unread = $pdo->prepare("SELECT COUNT(*) FROM notifikasi WHERE id_masyarakat = :id AND status_dibaca = FALSE");
$stmt_unread->execute(['id' => $id_masyarakat]);
$unread_count = $stmt_unread->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="../../index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Notifikasi</span>
                    <span class="block text-xs text-slate-500">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>
            <div class="flex gap-3 text-sm font-semibold text-slate-600">
                <a href="../../index.php" class="hover:text-red-600">Beranda</a>
                <a href="dashboard.php" class="hover:text-red-600">Dashboard</a>
                <a href="laporan.php" class="hover:text-red-600">Laporan Saya</a>
                <a href="buat-laporan.php" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Laporkan
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-bell text-amber-600"></i> Riwayat Notifikasi
            </h1>
            <p class="text-xs text-slate-500 mb-6">Anda memiliki <strong><?= $unread_count ?> </strong>notifikasi belum dibaca.</p>

            <?php if (empty($notifikasi_list)): ?>
                <div class="text-center py-16">
                    <i class="fa-solid fa-bell-slash text-4xl text-slate-300 mb-4"></i>
                    <h3 class="text-lg font-bold text-slate-600 mb-2">Tidak Ada Notifikasi</h3>
                    <p class="text-slate-400 text-sm">Notifikasi tentang laporan Anda akan muncul di sini.</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach($notifikasi_list as $notif): ?>
                        <div class="p-4 rounded-xl border <?= $notif['status_dibaca'] ? 'bg-slate-50 border-slate-200' : 'bg-amber-50 border-amber-200' ?>" id="notif-<?= $notif['id_notifikasi'] ?>">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-sm text-slate-900"><?= htmlspecialchars($notif['judul_notifikasi']) ?></h3>
                                <span class="text-xs text-slate-400"><?= $notif['tanggal_notifikasi'] ?> • <?= $notif['waktu_kirim'] ?></span>
                            </div>
                            <p class="text-sm text-slate-700"><?= htmlspecialchars($notif['isi_notifikasi']) ?></p>
                            <?php if ($notif['kode_unik']): ?>
                                <a href="detail-laporan.php?id=<?= $notif['id_laporan'] ?? '' ?>" class="text-xs text-red-600 hover:underline block mt-2">
                                    Lihat Detail Laporan (<?= htmlspecialchars($notif['kode_unik']) ?>)
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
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

    <!-- Script untuk menandai dibaca  -->
    <script>
        // Tandai semua sebagai dibaca saat halaman dibuka
        document.querySelectorAll('div[id^="notif-"]').forEach(el => {
            fetch('<?=dirname($_SERVER['PHP_SELF'])?>/proses-mark-read.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: el.id.replace('notif-', '')})
            }).catch(()=>{});
        });
    </script>
</body>
</html>