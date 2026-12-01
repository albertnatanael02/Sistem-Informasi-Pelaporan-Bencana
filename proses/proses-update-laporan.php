<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Cegah akses langsung jika bukan role masyarakat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    header("Location: ../auth/login.php");
    exit;
}

$id_masyarakat = $_SESSION['user_id'];
$id_laporan = (int)($_POST['id_laporan'] ?? 0);
$deskripsi_update = trim($_POST['deskripsi_update'] ?? '');

// Validasi
if ($id_laporan === 0 || $deskripsi_update === '') {
    $_SESSION['update_message'] = "Deskripsi update wajib diisi.";
    $_SESSION['update_message_type'] = 'error';
    header("Location: ../pages/masyarakat/detail-laporan.php?id=$id_laporan");
    exit;
}

// Cek panjang minimal update (100 karakter sesuai SRS)
if (strlen($deskripsi_update) < 100) {
    $_SESSION['update_message'] = "Deskripsi update minimal 100 karakter.";
    $_SESSION['update_message_type'] = 'error';
    header("Location: ../pages/masyarakat/detail-laporan.php?id=$id_laporan");
    exit;
}

// Pastikan laporan milik masyarakat yang login
$stmt = $pdo->prepare("SELECT id_laporan FROM laporan WHERE id_laporan = :id AND id_masyarakat = :id_masyarakat");
$stmt->execute(['id' => $id_laporan, 'id_masyarakat' => $id_masyarakat]);
if (!$stmt->fetch()) {
    $_SESSION['update_message'] = "Laporan tidak ditemukan atau Anda tidak memiliki akses.";
    $_SESSION['update_message_type'] = 'error';
    header("Location: ../pages/masyarakat/laporan.php");
    exit;
}

// Handle foto update
$foto_url = null;
if (isset($_FILES['foto_update']) && $_FILES['foto_update']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto_update'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    
    // Cek mime type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    
    if (in_array($mime_type, $allowed_types) && $file['size'] <= 5 * 1024 * 1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('update_', true) . '.' . $ext;
        $upload_dir = __DIR__ . '/../../assets/uploads/laporan/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $foto_url = '/assets/uploads/laporan/' . $filename;
        }
    }
}

// Simpan ke update_laporan
try {
    $stmt = $pdo->prepare("
        INSERT INTO update_laporan (id_laporan, id_masyarakat, deskripsi_update, foto_update, tanggal_update, waktu_update)
        VALUES (:id_laporan, :id_masyarakat, :deskripsi, :foto, CURRENT_DATE, CURRENT_TIME)
    ");
    $stmt->execute([
        ':id_laporan' => $id_laporan,
        ':id_masyarakat' => $id_masyarakat,
        ':deskripsi' => $deskripsi_update,
        ':foto' => $foto_url
    ]);

    $_SESSION['update_message'] = "Update laporan berhasil ditambahkan.";
    $_SESSION['update_message_type'] = 'success';
} catch (PDOException $e) {
    $_SESSION['update_message'] = "Gagal menyimpan update: " . $e->getMessage();
    $_SESSION['update_message_type'] = 'error';
}

header("Location: ../pages/masyarakat/detail-laporan.php?id=$id_laporan");
exit;