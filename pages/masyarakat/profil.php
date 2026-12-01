<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Cegah akses langsung jika belum login atau bukan role masyarakat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];

// Ambil data profil
$stmt = $pdo->prepare("SELECT * FROM masyarakat WHERE id_masyarakat = :id");
$stmt->execute(['id' => $id_masyarakat]);
$profil = $stmt->fetch();

// Proses update
$message = '';
$message_type = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_masyarakat']);
    $no_hp = trim($_POST['no_hp']);
    $username = trim($_POST['username']);

    try {
        $stmt_update = $pdo->prepare("UPDATE masyarakat SET nik = :nik, nama_masyarakat = :nama, no_hp = :no_hp, username = :username WHERE id_masyarakat = :id");
        $stmt_update->execute([
            ':nik' => $nik,
            ':nama' => $nama,
            ':no_hp' => $no_hp,
            ':username' => $username,
            ':id' => $id_masyarakat
        ]);

        $_SESSION['update_message'] = "Profil berhasil diperbarui.";
        $_SESSION['update_message_type'] = 'success';
        header("Location: profil.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['update_message'] = "Gagal update profil: " . $e->getMessage();
        $_SESSION['update_message_type'] = 'error';
        header("Location: profil.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">
    <?php include '../../components/navbar.php'; ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Notifikasi Pesan -->
        <?php if (isset($_SESSION['update_message'])): ?>
            <div class="mb-6 p-4 rounded-xl <?= $_SESSION['update_message_type'] === 'error' ? 'status-error' : 'status-success' ?>">
                <div class="flex items-center gap-3">
                    <i class="fa-solid <?= $_SESSION['update_message_type'] === 'error' ? 'fa-circle-xmark' : 'fa-circle-check' ?>"></i>
                    <span class="font-medium"><?= htmlspecialchars($_SESSION['update_message']) ?></span>
                </div>
            </div>
            <?php unset($_SESSION['update_message'], $_SESSION['update_message_type']); ?>
        <?php endif; ?>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-user-circle text-red-600"></i> Profil Masyarakat
            </h1>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Tampilan Profil Saat Ini -->
                <div class="p-5 bg-slate-50 rounded-xl border border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-800 mb-3">Data Tersimpan</h2>
                    <div class="space-y-2 text-sm">
                        <p><span class="text-slate-500 w-24 inline-block">NIK:</span> <span class="font-bold text-slate-900"><?= htmlspecialchars($profil['nik']) ?></span></p>
                        <p><span class="text-slate-500 w-24 inline-block">Nama:</span> <span class="font-bold text-slate-900"><?= htmlspecialchars($profil['nama_masyarakat']) ?></span></p>
                        <p><span class="text-slate-500 w-24 inline-block">No HP:</span> <span class="font-bold text-slate-900"><?= htmlspecialchars($profil['no_hp']) ?: 'Tidak Ada' ?></span></p>
                        <p><span class="text-slate-500 w-24 inline-block">Username:</span> <span class="font-bold text-slate-900"><?= htmlspecialchars($profil['username']) ?></span></p>
                    </div>
                </div>

                <!-- Form Edit Profil -->
                <div class="p-5 rounded-xl border border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-800 mb-3">Edit Data</h2>
                    <form method="POST" action="profil.php" class="space-y-3">
                        <input type="hidden" name="update_profil" value="1">
                        
                        <div>
                            <label for="nik" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">NIK *</label>
                            <input type="text" id="nik" name="nik" value="<?= htmlspecialchars($profil['nik']) ?>" required maxlength="255"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="nama_masyarakat" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap *</label>
                            <input type="text" id="nama_masyarakat" name="nama_masyarakat" value="<?= htmlspecialchars($profil['nama_masyarakat']) ?>" required maxlength="100"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="no_hp" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">No HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($profil['no_hp']) ?>" maxlength="20"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>

                        <div>
                            <label for="username" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Username</label>
                            <input type="text" id="username" name="username" value="<?= htmlspecialchars($profil['username']) ?>" required maxlength="50"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition">
                            <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include '../../components/footer.php'; ?>
</body>
</html>