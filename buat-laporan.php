<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cek apakah sudah login sebagai masyarakat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warga') {
    header("Location: ../auth/login.php");
    exit;
}

// Query untuk mendapatkan daftar jenis bencana
$stmt = $pdo->query("SELECT id_jenis_bencana, nama_bencana FROM jenis_bencana ORDER BY nama_bencana");
$jenis_bencana = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query untuk mendapatkan daftar desa/wilayah
$stmt = $pdo->query("SELECT id_desa, nama_desa FROM desa ORDER BY nama_desa");
$desa = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query untuk mendapatkan daftar sekolah (untuk MBG)
$stmt = $pdo->query("SELECT id_sekolah, nama_sekolah FROM sekolah ORDER BY nama_sekolah");
$sekolah = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Error & success message
$error = $_SESSION['lapor_error'] ?? '';
$success = $_SESSION['lapor_success'] ?? '';
unset($_SESSION['lapor_error'], $_SESSION['lapor_success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Bencana - SIPB</title>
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
            <a href="dashboard.php" class="text-slate-900 hover:text-red-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-bullhorn text-red-600"></i> Buat Laporan Bencana
            </h1>
            <p class="text-slate-600 text-sm mb-6">Isi formulir di bawah ini untuk melaporkan kejadian bencana. Laporan Anda akan masuk ke verifikasi petugas.</p>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if (!empty($success)): ?>
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <form action="../proses/proses-laporan.php" method="POST" enctype="multipart/form-data" id="reportForm" class="space-y-5">
                <!-- Identitas Pelapor -->
                <div class="border border-slate-200 rounded-xl p-4 mb-4">
                    <h2 class="text-lg font-semibold text-slate-800 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-id-badge text-blue-600"></i> Identitas Pelapor
                    </h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="nik" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">NIK *</label>
                            <input type="text" id="nik" name="nik" required maxlength="16" pattern="[0-9]{16}" 
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                   placeholder="Masukkan NIK 16 digit">
                            <div id="nik-error" class="text-xs text-red-500 mt-1 hidden">Format NIK tidak valid. Harus 16 digit angka.</div>
                        </div>
                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama_lengkap" required minlength="2"
                                   class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                   placeholder="Nama lengkap Anda">
                        </div>
                    </div>
                </div>

                <!-- Jenis Bencana -->
                <div>
                    <label for="jenis_bencana" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jenis Bencana *</label>
                    <select id="jenis_bencana" name="jenis_bencana" required 
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white">
                        <option value="">Pilih jenis bencana...</option>
                        <?php foreach ($jenis_bencana as $b): ?>
                            <option value="<?= $b['id_bencana'] ?>"><?= htmlspecialchars($b['nama_bencana']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Wilayah/Lokasi -->
                <div>
                    <label for="id_desa" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Wilayah/Lokasi *</label>
                    <select id="id_desa" name="id_desa" required 
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white">
                        <option value="">Pilih wilayah...</option>
                        <?php foreach ($desa as $d): ?>
                            <option value="<?= $d['id_desa'] ?>"><?= htmlspecialchars($d['nama_desa']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pilihan Sekolah (hanya untuk MBG) -->
                <div id="sekolah-section" class="hidden">
                    <label for="id_sekolah" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Sekolah Terkena MBG *</label>
                    <select id="id_sekolah" name="id_sekolah" required 
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white">
                        <option value="">Pilih sekolah...</option>
                        <?php foreach ($sekolah as $s): ?>
                            <option value="<?= $s['id_sekolah'] ?>"><?= htmlspecialchars($s['nama_sekolah']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Waktu Kejadian -->
                <div>
                    <label for="waktu_kejadian" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Waktu Kejadian *</label>
                    <input type="datetime-local" id="waktu_kejadian" name="waktu_kejadian" required 
                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Deskripsi Kejadian *</label>
                    <textarea id="deskripsi" name="deskripsi" required minlength="10" rows="4"
                              class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 resize-y"
                              placeholder="Jelaskan kejadian bencana secara detail..."></textarea>
                    <div id="deskripsi-charcount" class="text-xs text-slate-400 mt-1">0 / 500 karakter</div>
                </div>

                <!-- Foto Bukti -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Foto Bukti (.opsional)</label>
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-red-400 transition">
                        <i class="fa-solid fa-camera text-3xl text-slate-400 mb-2"></i>
                        <p class="text-slate-600 text-sm mb-2">Klik untuk mengunggah foto. Maks 5MB, format: JPG, PNG, GIF</p>
                        <input type="file" id="foto" name="foto" accept="image/*" class="hidden" id="foto-input">
                        <button type="button" onclick="document.getElementById('foto').click()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition">
                            Pilih Foto
                        </button>
                    </div>
                    <div id="foto-preview-container" class="mt-3 hidden">
                        <img id="foto-preview" class="max-h-32 mx-auto rounded-lg border border-slate-200">
                        <p class="text-xs text-slate-500 text-center mt-1">Klik foto untuk mengganti</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm shadow-md transition">
                    <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Laporan
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-6 text-center">
        <p>SIPB — Sistem Informasi Pelaporan Bencana | © 2026 Kelompok 4 - RPL</p>
    </footer>

    <script>
        // Toggle jenis bencana untuk menampilkan/hidden section sekolah
        document.getElementById('jenis_bencana').addEventListener('change', function() {
            const sekolahSection = document.getElementById('sekolah-section');
            if (this.value == 3) { // Asumsi MBG = id 3 (sesuaikan dengan DB)
                sekolahSection.classList.remove('hidden');
            } else {
                sekolahSection.classList.add('hidden');
            }
        });

        // Preview foto
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            // Validasi ukuran file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal adalah 5MB');
                return;
            }
            
            const preview = document.getElementById('foto-preview');
            preview.src = URL.createObjectURL(file);
            document.getElementById('foto-preview-container').classList.remove('hidden');
        });

        document.getElementById('foto-preview-container').addEventListener('click', function() {
            document.getElementById('foto').click();
        });

        // Character count deskripsi
        const deskripsi = document.getElementById('deskripsi');
        const charCount = document.getElementById('deskripsi-charcount');
        deskripsi.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count + ' / 500 karakter';
            if (count > 500) {
                charCount.className = 'text-xs text-red-500 mt-1';
            } else {
                charCount.className = 'text-xs text-slate-400 mt-1';
            }
        });

        // Set default datetime to now
        document.getElementById('waktu_kejadian').value = new Date().toISOString().slice(0, 16);

        // Client-side validation
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            const nik = document.getElementById('nik').value;
            if (!/^[0-9]{16}$/.test(nik)) {
                e.preventDefault();
                document.getElementById('nik-error').classList.remove('hidden');
            }
        });
    </script>
</body>
</html>