<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

$message = '';

// Handle POST registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_lengkap']);
    $no_hp = trim($_POST['no_hp']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $desa_id = (int)($_POST['desa_id'] ?? 0);

    // Validasi
    if (empty($nik) || empty($nama) || empty($username) || empty($password) || empty($confirm_password)) {
        $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Semua kolom wajib diisi.</div>";
    } elseif (!ctype_digit($nik) || strlen($nik) !== 16) {
        $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>NIK harus 16 digit angka.</div>";
    } elseif ($password !== $confirm_password) {
        $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Konfirmasi password tidak cocok.</div>";
    } elseif (strlen($password) < 8) {
        $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Password minimal 8 karakter.</div>";
    } else {
        // Cek NIK unik
        $stmt = $pdo->prepare("SELECT id_masyarakat FROM masyarakat WHERE nik = :nik");
        $stmt->execute(['nik' => $nik]);
        if ($stmt->fetch()) {
            $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>NIK sudah terdaftar.</div>";
        } else {
            // Cek Username unik
            $stmt = $pdo->prepare("SELECT id_masyarakat FROM masyarakat WHERE username = :u");
            $stmt->execute(['u' => $username]);
            if ($stmt->fetch()) {
                $message = "<div class='p-3 bg-red-100 text-red-700 rounded-lg'>Username sudah digunakan.</div>";
            } else {
                // Simpan
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO masyarakat (nik, nama_masyarakat, no_hp, username, password_hash, id_desa) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nik, $nama, $no_hp, $username, $hash, $desa_id ?: null]);
                
                $_SESSION['reg_success'] = true;
                header("Location: ../auth/login.php?registered=1");
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 p-6 text-center text-white">
            <a href="../../index.php" class="inline-flex items-center justify-center w-12 h-12 bg-red-600 rounded-xl mb-3 shadow-md">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </a>
            <h1 class="text-xl font-bold tracking-tight">Buat Akun Masyarakat</h1>
            <p class="text-xs text-slate-400 mt-1">Daftar untuk akses Laporan Saya & Notifikasi</p>
        </div>

        <div class="p-6 sm:p-8">
            <?= $message ?>
            
            <form action="registrasi.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">NIK (16 Digit)</label>
                    <input type="text" name="nik" maxlength="16" pattern="\d{16}" required placeholder="Contoh: 3273011234567890"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required placeholder="Sesuai KTP"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nomor HP (Opsional)</label>
                    <input type="tel" name="no_hp" placeholder="08xxxxxxxxxx"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Wilayah Domisili</label>
                    <select name="desa_id" class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                        <option value="">-- Pilih Desa --</option>
                        <!-- Ideally fetch from DB -->
                        <option value="1">Desa Lengkong</option>
                        <option value="2">Desa Citeureup</option>
                        <option value="3">Kelurahan Dago</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Username</label>
                    <input type="text" name="username" required placeholder="Minimal 4 karakter"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" name="confirm_password" required placeholder="Ulangi kata sandi"
                        class="w-full p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow-md transition">
                    Daftar Sekarang <i class="fa-solid fa-user-plus ml-1.5"></i>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="../auth/login.php" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Sudah punya akun? Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>