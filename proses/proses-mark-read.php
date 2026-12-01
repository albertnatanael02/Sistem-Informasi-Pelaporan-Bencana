<?php
// Endpoint untuk menandai notifikasi sebagai dibaca (REQ-55)
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'masyarakat') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id_notifikasi = (int)($input['id'] ?? 0);
$id_masyarakat = $_SESSION['user_id'];

if ($id_notifikasi <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    exit;
}

$stmt = $pdo->prepare("UPDATE notifikasi SET status_dibaca = TRUE WHERE id_notifikasi = :id AND id_masyarakat = :m");
$stmt->execute(['id' => $id_notifikasi, 'm' => $id_masyarakat]);

echo json_encode(['status' => 'success', 'updated' => $stmt->rowCount()]);