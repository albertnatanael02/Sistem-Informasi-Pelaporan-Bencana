<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_laporan = (int)($_GET['id'] ?? 0);
$id_masyarakat = $_SESSION['user_id'];

// Validasi kepemilikan laporan
$stmt = $pdo->prepare("SELECT * FROM laporan WHERE id_laporan = :id AND id_masyarakat = :m");
$stmt->execute(['id' => $id_laporan, 'm' => $id_masyarakat]);
$laporan = $stmt->fetch();

if (!$laporan) {
    header("Location: laporan.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deskripsi = trim($_POST['deskripsi_update']);
    $foto_update = null;

    if (empty($deskripsi)) {
        $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Deskripsi update wajib diisi.</div>";
    } else {
        // Upload foto opsional
        if (!empty($_FILES['foto_update']['name']) && $_FILES['foto_update']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/update/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $filename = uniqid() . '_' . basename($_FILES['foto_update']['name']);
            $destination = $upload_dir . $filename;
            
            if ($_FILES['foto_update']['size'] <= 5 * 1024 * 1024) {
                if (move_uploaded_file($_FILES['foto_update']['tmp_name'], $destination)) {
                    $foto_update = $destination;
                }
            }
        }

        try {
            $stmt_ins = $pdo->prepare("INSERT INTO update_laporan (id_laporan, id_masyarakat, deskripsi_update, foto_update) VALUES (?, ?, ?, ?)");
            $stmt_ins->execute([$id_laporan, $id_masyarakat, $deskripsi, $foto_update]);

            $_SESSION['form_message'] = "Update berhasil ditambahkan.";
            header("Location: detail-laporan.php?id=" . $id_laporan);
            exit;
        } catch (PDOException $e) {
            $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Update Laporan - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <header class="bg-white shadow-sm border-b border-slate-200 p-4">
        <div class="max-w-xl mx-auto flex justify-between items-center">
            <a href="detail-laporan.php?id=<?= $id_laporan ?>" class="text-sm font-semibold text-slate-600 hover:text-red-600">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Detail
            </a>
            <span class="text-xs font-bold text-slate-400">Kode: <?= htmlspecialchars($laporan['kode_unik']) ?></span>
        </div>
    </header>

    <main class="max-w-xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-pen text-emerald-600"></i> Tambah Perkembangan / Update
            </h1>
            <p class="text-xs text-slate-500 mb-6">Berikan informasi atau foto terbaru mengenai situasi di lapangan.</p>

            <?= $message ?>

            <form action="tambah-update.php?id=<?= $id_laporan ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Deskripsi Update (Wajib)</label>
                    <textarea name="deskripsi_update" rows="5" required placeholder="Tuliskan perkembangan situasi terkini..." class="w-full p-3 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Foto Bukti Terbaru (Opsional, Max 5MB)</label>
                    <input type="file" name="foto_update" accept="image/*" class="w-full text-sm p-2 border border-slate-300 rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition">
                    Kirim Update
                </button>
            </form>
        </div>
    </main>
</body>
</html>