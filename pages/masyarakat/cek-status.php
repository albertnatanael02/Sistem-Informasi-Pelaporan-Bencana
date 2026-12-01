<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

$hasil_pencarian = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['kode'])) {
    $kode = trim($_POST['kode_unik'] ?? $_GET['kode'] ?? '');
    
    if ($kode !== '') {
        $stmt = $pdo->prepare("
            SELECT 
                l.*,
                jb.nama_bencana as nama_jenis_bencana,
                d.nama_desa,
                s.nama_sekolah as nama_sekolah
            FROM laporan l
            JOIN jenis_bencana jb ON l.id_jenis_bencana = jb.id_jenis_bencana
            JOIN desa_wilayah d ON l.id_desa = d.id_desa
            LEFT JOIN sekolah s ON l.id_sekolah = s.id_sekolah
            WHERE l.kode_unik = :kode
            LIMIT 1
        ");
        $stmt->execute(['kode' => $kode]);
        $hasil_pencarian = $stmt->fetch();
        
        if (!$hasil_pencarian) {
            $error = "Laporan dengan kode unik '$kode' tidak ditemukan.";
        }
    } else {
        $error = "Masukkan kode unik laporan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacake Laporan (Cek Status) - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">
    <?php include '../../components/navbar.php'; ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-red-600"></i> Lacak Status Laporan
            </h1>
            <p class="text-xs text-slate-500 mb-6">Masukkan kode unik laporan untuk memeriksa status verifikasi dan penanganan tanpa harus login.</p>

            <form method="POST" action="cek-status.php" class="flex gap-3 mb-8">
                <input type="text" name="kode_unik" required placeholder="Contoh: LAP-674A1B2C3D" value="<?= htmlspecialchars($_POST['kode_unik'] ?? $_GET['kode'] ?? '') ?>"
                    class="flex-1 px-4 py-3 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 font-mono uppercase">
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-red-200">
                    Cari Status
                </button>
            </form>

            <?php if ($error): ?>
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($hasil_pencarian): ?>
                <div class="border border-slate-200 rounded-2xl p-6 bg-slate-50/50 space-y-4">
                    <div class="flex flex-wrap justify-between items-center gap-2 border-b border-slate-200 pb-4">
                        <div>
                            <span class="text-xs text-slate-500">Kode Laporan:</span>
                            <span class="font-bold font-mono text-slate-900 text-sm ml-1"><?= htmlspecialchars($hasil_pencarian['kode_unik']) ?></span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500">Tanggal:</span>
                            <span class="font-bold text-slate-900 text-sm ml-1"><?= date('d/m/Y H:i', strtotime($hasil_pencarian['tanggal_laporan'] . ' ' . $hasil_pencarian['waktu_laporan'])) ?></span>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-slate-500 block">Jenis Bencana</span>
                            <span class="font-bold text-slate-900"><?= htmlspecialchars($hasil_pencarian['nama_jenis_bencana']) ?></span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Lokasi Desa</span>
                            <span class="font-bold text-slate-900"><?= htmlspecialchars($hasil_pencarian['nama_desa']) ?></span>
                        </div>
                        <?php if ($hasil_pencarian['nama_sekolah']): ?>
                        <div class="md:col-span-2">
                            <span class="text-xs text-slate-500 block">Sekolah (MBG)</span>
                            <span class="font-bold text-slate-900"><?= htmlspecialchars($hasil_pencarian['nama_sekolah']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="md:col-span-2">
                            <span class="text-xs text-slate-500 block">Alamat Detail</span>
                            <span class="font-bold text-slate-900"><?= htmlspecialchars($hasil_pencarian['alamat_lokasi']) ?></span>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4 grid md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-xs text-slate-500 block mb-1">Status Verifikasi</span>
                            <?php 
                            $v_class = '';
                            switch($hasil_pencarian['status_verifikasi']) {
                                case 'Disetujui': $v_class = 'bg-emerald-100 text-emerald-800'; break;
                                case 'Ditolak': $v_class = 'bg-red-100 text-red-800'; break;
                                default: $v_class = 'bg-amber-100 text-amber-800'; break;
                            }
                            ?>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase <?= $v_class ?>">
                                <?= htmlspecialchars($hasil_pencarian['status_verifikasi']) ?>
                            </span>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-xs text-slate-500 block mb-1">Status Penanganan</span>
                            <?php 
                            $p_class = '';
                            switch($hasil_pencarian['status_penanganan']) {
                                case 'Selesai': $p_class = 'bg-emerald-100 text-emerald-800'; break;
                                case 'Sedang Ditangani': $p_class = 'bg-blue-100 text-blue-800'; break;
                                default: $p_class = 'bg-slate-100 text-slate-800'; break;
                            }
                            ?>
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase <?= $p_class ?>">
                                <?= htmlspecialchars($hasil_pencarian['status_penanganan']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl border border-slate-200 text-xs text-slate-600">
                        <span class="font-bold text-slate-800 block mb-1">Catatan Privasi:</span>
                        Sesuai standar privasi SRS (REQ-63), NIK dan nama lengkap pelapor disembunyikan pada pencarian publik untuk melindungi data pribadi pelapor.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../../components/footer.php'; ?>
</body>
</html>