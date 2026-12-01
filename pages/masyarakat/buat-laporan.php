<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Cek otentikasi role masyarakat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$message = $_SESSION['form_message'] ?? '';
unset($_SESSION['form_message']);

// Logic handling form submission (Modul 3 - Pelaporan Bencana)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_lengkap']);
    $jenis_bencana_id = $_POST['jenis_bencana'];
    $desa_id = $_POST['desa_id'];
    $sekolah_id = $_POST['sekolah_id'] ?? null;
    $judul = trim($_POST['judul_laporan']);
    $deskripsi = trim($_POST['deskripsi']);
    $tanggal_kejadian = $_POST['tanggal_kejadian'];
    $waktu_kejadian = $_POST['waktu_kejadian'];
    $alamat_lokasi = trim($_POST['alamat_lokasi']);
    $jumlah_korban = $_POST['jumlah_korban'] ?? 0;
    $dampak = $_POST['dampak'] ?? '';
    $foto_files = $_FILES['foto_bukti'] ?? [];

    // VALIDASI
    if (empty($nik) || empty($nama) || empty($jenis_bencana_id) || empty($desa_id) || empty($judul) || empty($deskripsi) || empty($tanggal_kejadian) || empty($waktu_kejadian) || empty($alamat_lokasi)) {
        $_SESSION['form_message'] = "<div class='p-3 bg-red-100 text-red-700 rounded-lg text-sm'>Semua kolom wajib diisi.</div>";
        header("Location: buat-laporan.php");
        exit;
    }

    // Cek apakah masyarakat terdaftar (REQ-63)
    $stmt_cek = $pdo->prepare("SELECT id_masyarakat FROM masyarakat WHERE nik = :nik LIMIT 1");
    $stmt_cek->execute(['nik' => $nik]);
    if (!$stmt_cek->fetch()) {
        $_SESSION['form_message'] = "<div class='p-3 bg-red-100 text-red-700 rounded-lg text-sm'>NIK tidak terdaftar di sistem.</div>";
        header("Location: buat-laporan.php");
        exit;
    }

    // PROSES UPLOAD FOTO
    $foto_urls = [];
    if (!empty($foto_files['name'][0])) {
        $upload_dir = 'uploads/laporan/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $max_files = 5;
        foreach ($foto_files['name'] as $key => $filename) {
            if ($key >= $max_files) break;
            $tmp_name = $foto_files['tmp_name'][$key];
            $file_size = $foto_files['size'][$key];

            if ($file_size > 5 * 1024 * 1024) {
                continue; // Skip file > 5MB
            }

            $new_file_name = uniqid() . '_' . basename($filename);
            $destination = $upload_dir . $new_file_name;

            if (move_uploaded_file($tmp_name, $destination)) {
                $foto_urls[] = $destination;
            }
        }
    }

    // SIMPAN LAPORAN (REQ-8)
    try {
        $kode_unik = 'LAPORAN_' . strtoupper(substr(uniqid(), -6));
        $stmt_insert = $pdo->prepare("INSERT INTO laporan (kode_unik, id_masyarakat, id_jenis_bencana, id_desa, id_sekolah, judul_laporan, deskripsi, tanggal_kejadian, waktu_kejadian, alamat_lokasi, status_verifikasi, status_penanganan, tingkat_keparahan) 
                                    VALUES (:kode, :id_masyarakat, :id_jenis, :id_desa, :id_sekolah, :judul, :deskripsi, :tgl_kej, :wkt_kej, :alamat, 'Menunggu Verifikasi', 'Belum Ditangani', 'Sedang Ditangani')");
        
        $stmt_insert->execute([
            ':kode' => $kode_unik,
            ':id_masyarakat' => $_SESSION['user_id'],
            ':id_jenis' => $jenis_bencana_id,
            ':id_desa' => $desa_id,
            ':id_sekolah' => $sekolah_id,
            ':judul' => $judul,
            ':deskripsi' => $deskripsi,
            ':tgl_kej' => $tanggal_kejadian,
            ':wkt_kej' => $waktu_kejadian,
            ':alamat' => $alamat_lokasi
        ]);
        $new_id_laporan = $pdo->lastInsertId();

        // SIMPAN FOTO
        if (!empty($foto_urls)) {
            $stmt_foto = $pdo->prepare("INSERT INTO foto_laporan (id_laporan, url_foto) VALUES (?, ?)");
            foreach ($foto_urls as $url) {
                $stmt_foto->execute([$new_id_laporan, $url]);
            }
        }
        
        // Notifikasi diterima (REQ-51)
        $stmt_notif = $pdo->prepare("INSERT INTO notifikasi (id_laporan, id_masyarakat, judul_notifikasi, isi_notifikasi, jenis_notifikasi) VALUES (?, ?, ?, ?, 'INFO')");
        $stmt_notif->execute([$new_id_laporan, $_SESSION['user_id'], 'Laporan Berhasil Diterima', 'Laporan Anda dengan Kode ' . $kode_unik . ' berhasil dikirim. Status: Menunggu Verifikasi.', 'INFO']);

        $_SESSION['form_message'] = "<div class='p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm mb-4'><strong>Berhasil!</strong> Laporan terkirim dengan Kode Unik: <strong>$kode_unik</strong>. Status awal: Menunggu Verifikasi.</div>";
        header("Location: cek-status.php?kode=" . $kode_unik);
        exit;

    } catch (PDOException $e) {
        $_SESSION['form_message'] = "<div class='p-3 bg-red-100 text-red-700 rounded-lg text-sm'>Database Error: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Bencana - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-slate-200 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="../../index.php" class="text-xl font-extrabold text-red-600 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> SIPB
            </a>
            <nav class="flex gap-4 text-sm font-semibold text-slate-600">
                <a href="../../index.php" class="hover:text-red-600">Beranda</a>
                <a href="dashboard.php" class="hover:text-red-600">Dashboard</a>
                <a href="laporan.php" class="hover:text-red-600">Laporan Saya</a>
            </nav>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-10">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-red-600"></i> Buat Laporan Bencana 
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">Dilengkapi fitur Draft Offline otomatis.</p>
                </div>
                <!-- Indikator Status Draft / Koneksi -->
                <div id="connection-status" class="px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" id="status-dot"></span>
                    <span id="status-text">Online (Draft Disimpan Lokal)</span>
                </div>
            </div>

            <?= $message ?>

            <form id="laporan-form" action="buat-laporan.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <fieldset class="border p-4 rounded-xl border-slate-200 bg-slate-50/50">
                    <legend class="text-base font-bold text-slate-700 px-2">Identitas Pelapor (Otomatis)</legend>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIK</label>
                            <input type="text" name="nik" value="<?= htmlspecialchars($_SESSION['nik'] ?? '') ?>" required readonly class="w-full p-2.5 border rounded-lg bg-slate-100 text-sm font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($_SESSION['nama'] ?? '') ?>" required readonly class="w-full p-2.5 border rounded-lg bg-slate-100 text-sm font-bold text-slate-700">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded-xl border-slate-200">
                    <legend class="text-base font-bold text-slate-700 px-2">Detail Kejadian Bencana</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Bencana</label>
                            <select name="jenis_bencana" id="jenis_bencana" required class="w-full p-2.5 border rounded-lg text-sm">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="1">Keracunan MBG</option>
                                <option value="2">Banjir</option>
                                <option value="3">Longsor</option>
                                <option value="4">Kebakaran</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Wilayah (Desa)</label>
                            <select name="desa_id" id="desa_id" required class="w-full p-2.5 border rounded-lg text-sm">
                                <option value="">-- Pilih Desa --</option>
                                <option value="1">Desa Lengkong</option>
                                <option value="2">Desa Citeureup</option>
                                <option value="3">Kelurahan Dago</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Detail</label>
                            <input type="text" name="alamat_lokasi" id="alamat_lokasi" placeholder="Contoh: Jl. Raya No. 12" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Kejadian</label>
                            <input type="date" name="tanggal_kejadian" id="tanggal_kejadian" value="<?= date('Y-m-d') ?>" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Waktu Kejadian</label>
                            <input type="time" name="waktu_kejadian" id="waktu_kejadian" value="<?= date('H:i') ?>" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                    </div>

                    <!-- Form Dinamis MBG (REQ-5) -->
                    <div id="mbg_form" class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl hidden">
                        <p class="text-sm font-bold text-amber-900 mb-3"><i class="fa-solid fa-school text-amber-700 mr-1"></i> Detail Khusus Kasus Keracunan MBG (Makan Bergizi Gratis)</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Sekolah Terkait</label>
                                <select name="sekolah_id" id="sekolah_id" class="w-full p-2.5 border rounded-lg text-sm">
                                    <option value="">-- Pilih Sekolah --</option>
                                    <option value="1">SDN Lengkong 01</option>
                                    <option value="2">SDN Bojongsoang 02</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Korban Terdampak</label>
                                <input type="number" name="jumlah_korban" id="jumlah_korban" value="0" min="0" class="w-full p-2.5 border rounded-lg text-sm">
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded-xl border-slate-200">
                    <legend class="text-base font-bold text-slate-700 px-2">Judul, Deskripsi & Bukti Foto</legend>
                    <div class="space-y-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Laporan</label>
                            <input type="text" name="judul_laporan" id="judul_laporan" placeholder="Contoh: Banjir Bandang RT 04" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Kronologi Kejadian</label>
                            <textarea name="deskripsi" id="deskripsi" rows="5" required placeholder="Jelaskan kronologi kejadian secara rinci..." class="w-full p-3 border rounded-lg text-sm focus:ring-red-500 focus:border-red-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Upload Bukti Foto (Maks 5 Foto, Max 5MB/file)</label>
                            <input type="file" name="foto_bukti[]" multiple accept="image/*" class="w-full text-sm p-2 border rounded-lg bg-slate-50">
                        </div>
                    </div>
                </fieldset>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 py-3.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-base shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Laporan ke Sistem
                    </button>
                    <button type="button" id="btn-save-draft" onclick="manualSaveDraft()" class="px-5 py-3.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition flex items-center gap-2" title="Simpan draft secara manual">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Draft
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Script Implementasi Draft Offline (localStorage) -->
    <script>
        const form = document.getElementById('laporan-form');
        const draftKey = 'sipb_laporan_draft_<?= $_SESSION['user_id'] ?>';
        const statusDot = document.getElementById('status-dot');
        const statusText = document.getElementById('status-text');

        // Form fields to save
        const fieldIds = ['jenis_bencana', 'desa_id', 'alamat_lokasi', 'tanggal_kejadian', 'waktu_kejadian', 'sekolah_id', 'jumlah_korban', 'judul_laporan', 'deskripsi'];

        // 1. Load Draft on startup if exists
        window.addEventListener('DOMContentLoaded', () => {
            const savedDraft = localStorage.getItem(draftKey);
            if (savedDraft) {
                try {
                    const data = JSON.parse(savedDraft);
                    fieldIds.forEach(id => {
                        if (data[id] !== undefined && document.getElementById(id)) {
                            document.getElementById(id).value = data[id];
                        }
                    });
                    // Trigger MBG toggle if jenis_bencana = 1
                    if (data['jenis_bencana'] === '1') {
                        document.getElementById('mbg_form').classList.remove('hidden');
                    }
                    showStatus('Draft Tersimpan Lokal (Offline)', 'bg-amber-500');
                } catch (e) {
                    console.error("Gagal memuat draft", e);
                }
            }
            checkOnlineStatus();
        });

        // 2. Auto-save draft on input change
        fieldIds.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', () => {
                    saveDraftToLocalStorage();
                });
                el.addEventListener('change', () => {
                    saveDraftToLocalStorage();
                });
            }
        });

        function saveDraftToLocalStorage() {
            const data = {};
            fieldIds.forEach(id => {
                const el = document.getElementById(id);
                if (el) data[id] = el.value;
            });
            localStorage.setItem(draftKey, JSON.stringify(data));
            if (!navigator.onLine) {
                showStatus('Koneksi Terputus - Draft Disimpan Offline', 'bg-red-500');
            } else {
                showStatus('Draft Tersimpan Otomatis', 'bg-blue-500');
            }
        }

        function manualSaveDraft() {
            saveDraftToLocalStorage();
            alert('Draft laporan berhasil disimpan secara lokal.');
        }

        // 3. Toggle MBG Form
        document.getElementById('jenis_bencana').addEventListener('change', function() {
            const mbgForm = document.getElementById('mbg_form');
            if (this.value === '1') {
                mbgForm.classList.remove('hidden');
            } else {
                mbgForm.classList.add('hidden');
            }
            saveDraftToLocalStorage();
        });

        // 4. Clear draft on successful submit
        form.addEventListener('submit', () => {
            localStorage.removeItem(draftKey);
        });

        // 5. Network Status listener
        window.addEventListener('online', () => {
            checkOnlineStatus();
            // Optional: Auto submit draft if desired, but SRS says "memberikan opsi atau melakukan pengiriman ulang"
            if (localStorage.getItem(draftKey)) {
                if (confirm('Koneksi internet kembali pulih dan ditemukan Draft Laporan tersimpan offline. Apakah Anda ingin mengirimkannya sekarang?')) {
                    form.submit();
                }
            }
        });

        window.addEventListener('offline', () => {
            checkOnlineStatus();
        });

        function checkOnlineStatus() {
            if (navigator.onLine) {
                statusDot.className = "w-2 h-2 rounded-full bg-emerald-500 animate-pulse";
                statusText.textContent = "Online (Siap Kirim)";
            } else {
                statusDot.className = "w-2 h-2 rounded-full bg-red-500 animate-pulse";
                statusText.textContent = "Offline (Mode Draft Aktif)";
            }
        }
    </script>
</body>
</html>