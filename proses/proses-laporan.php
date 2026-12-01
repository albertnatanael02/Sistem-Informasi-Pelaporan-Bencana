<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cegah akses langsung jika bukan role masyarakat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];

// Ambil data formulir
$nik = trim($_POST['nik'] ?? '');
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$id_jenis_bencana = (int)($_POST['id_jenis_bencana'] ?? 0);
$id_desa = (int)($_POST['id_desa'] ?? 0);
$alamat_lokasi = trim($_POST['alamat_lokasi'] ?? '');
$tanggal_kejadian = trim($_POST['tanggal_kejadian'] ?? '');
$waktu_kejadian = trim($_POST['waktu_kejadian'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$jumlah_korban = (int)($_POST['jumlah_korban'] ?? 0);
$dampak_lain = trim($_POST['dampak_lain'] ?? '');
$id_sekolah = (int)($_POST['id_sekolah'] ?? 0);

// Validasi input wajib
$errors = [];

if ($nik === '') {
    $errors[] = "NIK wajib diisi.";
}
if ($nama_lengkap === '') {
    $errors[] = "Nama lengkap wajib diisi.";
}
if ($id_jenis_bencana === 0) {
    $errors[] = "Jenis bencana wajib dipilih.";
}
if ($id_desa === 0) {
    $errors[] = "Lokasi desa wajib dipilih.";
}
if ($alamat_lokasi === '') {
    $errors[] = "Alamat lokasi wajib diisi.";
}
if ($tanggal_kejadian === '') {
    $errors[] = "Tanggal kejadian wajib diisi.";
}
if ($waktu_kejadian === '') {
    $errors[] = "Waktu kejadian wajib diisi.";
}
if ($deskripsi === '') {
    $errors[] = "Deskripsi kejadian wajib diisi.";
}

// Validasi NIK panjang
if ($nik !== '' && strlen($nik) < 16) {
    $errors[] = "NIK minimal 16 digit.";
}

// Cek validasi deskripsi minimal 50 karakter
if ($deskripsi !== '' && strlen($deskripsi) < 50) {
    $errors[] = "Deskripsi minimal 50 karakter.";
}

// Jika ada error, kembali ke form dengan pesan error
if (!empty($errors)) {
    $_SESSION['lapor_message'] = "Validasi gagal: " . implode(" ", $errors);
    $_SESSION['lapor_message_type'] = 'error';
    header("Location: ../pages/masyarakat/buat-laporan.php");
    exit;
}

// Deteksi duplikasi: cari laporan aktif dengan jenis bencana dan wilayah yang sama
$cek_duplikat = $pdo->prepare("
    SELECT id_laporan FROM laporan 
    WHERE id_masyarakat = :id_masyarakat 
    AND id_jenis_bencana = :id_jenis_bencana 
    AND id_desa = :id_desa 
    AND tanggal_kejadian = :tanggal 
    AND status_verifikasi = 'Menunggu Verifikasi'
    LIMIT 1
");
$cek_duplikat->execute([
    ':id_masyarakat' => $id_masyarakat,
    ':id_jenis_bencana' => $id_jenis_bencana,
    ':id_desa' => $id_desa,
    ':tanggal' => $tanggal_kejadian
]);

if ($cek_duplikat->fetch()) {
    $_SESSION['lapor_message'] = "Ditemukan laporan aktif dengan jenis bencana dan lokasi yang sama yang masih menunggu verifikasi. Anda dapat menambahkan update jika berhak.";
    $_SESSION['lapor_message_type'] = 'warning';
    header("Location: ../pages/masyarakat/buat-laporan.php");
    exit;
}

// Proses upload foto
$foto_urls = [];
$foto_tmp = $_FILES['foto_bukti'] ?? [];

// Handle multiple file uploads
if (is_array($foto_tmp['name']) && count($foto_tmp['name']) > 0) {
    $count = 0;
    foreach ($foto_tmp['name'] as $idx => $name) {
        $tmp_name = $foto_tmp['tmp_name'][$idx] ?? '';
        $size = $foto_tmp['size'][$idx] ?? 0;
        $error = $foto_tmp['error'][$idx] ?? UPLOAD_ERR_NO_FILE;

        // Cek error upload
        if ($error !== UPLOAD_ERR_OK) {
            continue;
        }

        // Cek format dan ukuran
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_finish($finfo);
        $mime_type = $mime_type ?? '';

        if (!in_array($mime_type, $allowed_types)) {
            continue; // Skip file format salah
        }

        if ($size > 5 * 1024 * 1024) { // 5MB per foto
            continue; // Skip file terlalu besar
        }

        // Generate nama file unik
        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $ext = $ext ? '.' . $ext : '';
        $filename = uniqid('lapor_', true) . $ext;
        $upload_path = __DIR__ . '/../../assets/uploads/laporan/' . $filename;

        // Buat folder jika tidak ada
        if (!is_dir(__DIR__ . '/../../assets/uploads/laporan')) {
            mkdir(__DIR__ . '/../../assets/uploads/laporan', 0755, true);
        }

        // Pindahkan file
        if (move_uploaded_file($tmp_name, $upload_path)) {
            $foto_urls[] = '/' . ltrim($upload_path, '.');
            $count++;
            if ($count >= 5) break; // Maks 5 foto
        }
    }
}

// Generate kode unik laporan
$kode_unik = 'LAP-' . strtoupper(uniqid());

// Persiapkan id_sekolah (hanya untuk MBG)
$sekolah_value = ($id_jenis_bencana > 0) ? $id_sekolah : null;

// Persiapkan status awal
$status_verifikasi = 'Menunggu Verifikasi';
$status_penanganan = 'Belum Ditangani';

// Masukkan ke database laporan
$stmt = $pdo->prepare("
    INSERT INTO laporan (
        kode_unik, id_masyarakat, id_jenis_bencana, id_desa, id_sekolah,
        judul_laporan, deskripsi, tanggal_kejadian, waktu_kejadian,
        alamat_lokasi, status_verifikasi, status_penanganan, tingkat_keparahan
    ) VALUES (
        :kode_unik, :id_masyarakat, :id_jenis_bencana, :id_desa, :id_sekolah,
        :judul, :deskripsi, :tanggal, :waktu, :alamat, :status_v, :status_p, :tkp
    )
");

// Judul laftar dari jenis bencana atau deskripsi
$judul_laporan = htmlspecialchars($_POST['id_jenis_bencana'] > 0 ? 
    // Cari nama jenis bencana
    $pdo->prepare("SELECT nama_bencana FROM jenis_bencana WHERE id_jenis_bencana = :id")->execute([':id' => $_POST['id_jenis_bencana']])->fetch()['nama_bencana'] 
    : 'Laporan Bencana');

try {
    $stmt->execute([
        ':kode_unik' => $kode_unik,
        ':id_masyarakat' => $id_masyarakat,
        ':id_jenis_bencana' => $id_jenis_bencana,
        ':id_desa' => $id_desa,
        ':id_sekolah' => $id_sekolah,
        ':judul' => $judul_laporan,
        ':deskripsi' => $deskripsi,
        ':tanggal' => $tanggal_kejadian,
        ':waktu' => $waktu_kejadian,
        ':alamat' => $alamat_lokasi,
        ':status_v' => $status_verifikasi,
        ':status_p' => $status_penanganan,
        ':tkp' => null
    ]);
    
    $id_laporan_baru = $pdo->lastInsertId();
    
    // Simpan foto ke tabel foto_laporan
    foreach ($foto_urls as $url_foto) {
        $stmt_foto = $pdo->prepare("
            INSERT INTO foto_laporan (id_laporan, url_foto, keterangan_foto, tanggal_upload, waktu_upload)
            VALUES (:id_laporan, :url_foto, '', CURDATE(), CURTIME())
        ");
        $stmt_foto->execute([
            ':id_laporan' => $id_laporan_baru,
            ':url_foto' => $url_foto
        ]);
    }
    
    // Kirim notifikasi ke pelapor (opsional, bisa dilakukan lewat sistem notifikasi)
    // Sementara catat saja laporan berhasil terkirim
    
    $_SESSION['lapor_message'] = "Laporan berhasil dikirim! Kode unik: $kode_unik. Status Menunggu Verifikasi.";
    $_SESSION['lapor_message_type'] = 'success';
    header("Location: ../pages/masyarakat/buat-laporan.php");
    exit;
    
} catch (PDOException $e) {
    error_log("Kesalahan proses laporan: " . $e->getMessage());
    $_SESSION['lapor_message'] = "Gagal menyimpan laporan ke database: " . $e->getMessage();
    $_SESSION['lapor_message_type'] = 'error';
    header("Location: ../pages/masyarakat/buat-laporan.php");
    exit;
}