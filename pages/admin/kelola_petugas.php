<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";
if (isset($_GET['status'])) {
    $alert_map = [
        'sukses'        => 'Petugas baru berhasil didaftarkan!',
        'updated'       => 'Data dan penempatan petugas berhasil diperbarui!',
        'status_ubah'   => 'Status keaktifan petugas berhasil diubah!',
        'reset_pass'    => 'Password petugas berhasil direset menjadi sama dengan Username/NIP-nya!'
    ];
    if (isset($alert_map[$_GET['status']])) {
        $pesan = "<div class='alert alert-success py-2 small'><i class='bi bi-check-circle-fill me-2'></i>" . $alert_map[$_GET['status']] . "</div>";
    }
}

// 1. Proses Simpan Petugas Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah') {
    $username_petugas = trim($_POST['username']);
    $nama_petugas     = trim($_POST['nama_petugas']);
    $id_desa          = (int) $_POST['id_desa'];
    $auto_password    = password_hash($username_petugas, PASSWORD_DEFAULT);

    if (empty($username_petugas) || empty($nama_petugas) || $id_desa <= 0) {
        $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Harap lengkapi semua data dan pilih wilayah hingga tingkat Desa/Kelurahan!</div>";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO petugas (id_desa, nama_petugas, username, password_hash, status_aktif) VALUES (?, ?, ?, ?, TRUE)");
            $stmt->execute([$id_desa, $nama_petugas, $username_petugas, $auto_password]);

            header("Location: kelola_petugas.php?status=sukses");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == '23505') {
                $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Gagal: Username / NIP <b>" . htmlspecialchars($username_petugas) . "</b> sudah terdaftar!</div>";
            } else {
                $pesan = "<div class='alert alert-danger py-2 small'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}

// 2. Proses Edit Data, Wilayah & Status Petugas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'edit') {
    $id_petugas       = (int) $_POST['id_petugas'];
    $username_petugas = trim($_POST['username']);
    $nama_petugas     = trim($_POST['nama_petugas']);
    $id_desa          = (int) $_POST['id_desa'];
    $status_aktif     = ($_POST['status_aktif'] === '1') ? 'true' : 'false';

    if ($id_petugas <= 0 || empty($username_petugas) || empty($nama_petugas) || $id_desa <= 0) {
        $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Data perubahan tidak valid. Pastikan wilayah hingga Desa terisi!</div>";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE petugas SET username = ?, nama_petugas = ?, id_desa = ?, status_aktif = ? WHERE id_petugas = ?");
            $stmt->execute([$username_petugas, $nama_petugas, $id_desa, $status_aktif, $id_petugas]);

            header("Location: kelola_petugas.php?status=updated");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == '23505') {
                $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Gagal: Username / NIP <b>" . htmlspecialchars($username_petugas) . "</b> sudah dipakai petugas lain!</div>";
            } else {
                $pesan = "<div class='alert alert-danger py-2 small'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}

// 3. Proses Toggle Cepat Status Aktif/Nonaktif
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'toggle_status') {
    $id_petugas  = (int) $_POST['id_petugas'];
    $status_baru = ($_POST['status_baru'] === '1') ? 'true' : 'false';

    $stmt = $pdo->prepare("UPDATE petugas SET status_aktif = ? WHERE id_petugas = ?");
    $stmt->execute([$status_baru, $id_petugas]);

    header("Location: kelola_petugas.php?status=status_ubah");
    exit;
}

// 4. Proses Reset Password ke Username Default
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'reset_password') {
    $id_petugas       = (int) $_POST['id_petugas'];
    $username_petugas = trim($_POST['username']);
    $new_hash         = password_hash($username_petugas, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE petugas SET password_hash = ? WHERE id_petugas = ?");
    $stmt->execute([$new_hash, $id_petugas]);

    header("Location: kelola_petugas.php?status=reset_pass");
    exit;
}

// Hanya ambil daftar Provinsi unik (Kab/Kota, Kecamatan, Desa dimuat via AJAX agar super ringan)
$provinsi_list = $pdo->query("
    SELECT MIN(id_provinsi) AS id_provinsi, nama_provinsi
    FROM provinsi
    GROUP BY nama_provinsi
    ORDER BY nama_provinsi ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Logika Pencarian Petugas
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$base_query = "
    SELECT p.*, d.nama_desa, d.id_kecamatan,
           kec.nama_kecamatan, kec.id_kabupaten_kota,
           kab.nama_kabupaten_kota, kab.jenis_wilayah, kab.id_provinsi,
           prov.nama_provinsi
    FROM petugas p
    JOIN desa_wilayah d ON p.id_desa = d.id_desa
    JOIN kecamatan kec ON d.id_kecamatan = kec.id_kecamatan
    JOIN kabupaten_kota kab ON kec.id_kabupaten_kota = kab.id_kabupaten_kota
    JOIN provinsi prov ON kab.id_provinsi = prov.id_provinsi
";

if ($cari !== '') {
    $like = "%" . $cari . "%";
    $stmt_cari = $pdo->prepare($base_query . "
        WHERE p.nama_petugas ILIKE ? 
           OR p.username ILIKE ?
           OR d.nama_desa ILIKE ?
           OR kec.nama_kecamatan ILIKE ?
           OR kab.nama_kabupaten_kota ILIKE ?
           OR prov.nama_provinsi ILIKE ?
        ORDER BY p.id_petugas DESC
    ");
    $stmt_cari->execute([$like, $like, $like, $like, $like, $like]);
    $daftar_petugas = $stmt_cari->fetchAll(PDO::FETCH_ASSOC);
} else {
    $daftar_petugas = $pdo->query($base_query . " ORDER BY p.id_petugas DESC")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Petugas - SIPD Bencana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F4F7FA;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .sidebar {
            width: 265px;
            min-height: 100vh;
            background-color: #112A4A;
            color: #FFFFFF;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .logo-circle {
            width: 40px;
            height: 40px;
            background-color: #E65100;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #FFFFFF;
            flex-shrink: 0;
        }
        .nav-menu {
            padding: 16px 12px;
            list-style: none;
            margin: 0;
        }
        .nav-menu li { margin-bottom: 6px; }
        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            color: #CBD5E1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }
        .nav-menu a.active {
            background-color: #1565C0;
            color: #FFFFFF;
            font-weight: 600;
        }
        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .main-wrapper {
            margin-left: 265px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #FFFFFF;
            height: 70px;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            border-bottom: 1px solid #E2E8F0;
        }
        .content-area { padding: 28px 32px; }
        .card-sipd {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(17, 42, 74, 0.03);
        }
        .btn-sipd {
            background-color: #1565C0;
            border-color: #1565C0;
            color: #FFFFFF;
            font-weight: 600;
        }
        .btn-sipd:hover {
            background-color: #0D47A1;
            border-color: #0D47A1;
            color: #FFFFFF;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div>
        <div class="sidebar-brand">
            <div class="logo-circle">
                <i class="bi bi-exclamation-triangle-fill text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-bold fs-6 lh-1">SIPD Bencana</div>
                <div style="font-size: 0.68rem; color: #94A3B8; margin-top: 4px;">
                    Sistem Informasi Pelaporan & Penanganan Bencana
                </div>
            </div>
        </div>

        <ul class="nav-menu">
            <li><a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a></li>
            <li><a href="kelola_petugas.php" class="active"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="kelola_masyarakat.php"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="data_wilayah.php"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
            <li><a href="#"><i class="bi bi-clock-history"></i> Riwayat Laporan</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="px-3 mb-3">
            <div style="font-size: 0.72rem; color: #94A3B8;">Hak Akses Sistem</div>
            <div class="small fw-semibold text-white"><i class="bi bi-shield-check me-1 text-info"></i> Administrator Pusat</div>
        </div>
        <ul class="nav-menu p-0">
            <li><a href="../../proses/proses-logout.php" class="text-danger-emphasis"><i class="bi bi-box-arrow-left"></i> Keluar</a></li>
        </ul>
    </div>
</aside>

<!-- Main Content -->
<div class="main-wrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold text-dark small"><?= htmlspecialchars($_SESSION['nama']); ?></div>
                <div class="text-muted" style="font-size: 0.75rem;">Administrator Sistem</div>
            </div>
        </div>
    </header>

    <main class="content-area">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Pengelolaan Data Petugas</h4>
            <p class="text-muted small mb-0">Daftarkan petugas penanganan bencana, atur status keaktifan, serta mutasi wilayah tugas.</p>
        </div>

        <!-- Form Pendaftaran Petugas -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Daftarkan Petugas Baru</h6>
            <?= $pesan; ?>

            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Username / NIP Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: 198804122026011001 atau petugas_lengkong" required>
                        <div class="form-text" style="font-size: 0.72rem;">Digunakan sebagai Username sekaligus Password awal petugas.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_petugas" class="form-control" placeholder="Masukkan nama lengkap beserta gelar (jika ada)" required>
                    </div>
                </div>

                <!-- Jabaran Wilayah Tugas Berjenjang -->
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="small fw-bold text-dark mb-2"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Penempatan Wilayah Tugas</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small text-secondary mb-1">1. Provinsi <span class="text-danger">*</span></label>
                            <select id="select_provinsi" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php foreach ($provinsi_list as $prov): ?>
                                    <option value="<?= $prov['id_provinsi']; ?>"><?= htmlspecialchars($prov['nama_provinsi']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small text-secondary mb-1">2. Kabupaten / Kota <span class="text-danger">*</span></label>
                            <select id="select_kabupaten" class="form-select form-select-sm" disabled required>
                                <option value="">-- Pilih Kab/Kota --</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small text-secondary mb-1">3. Kecamatan <span class="text-danger">*</span></label>
                            <select id="select_kecamatan" class="form-select form-select-sm" disabled required>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small text-secondary mb-1">4. Desa / Kelurahan <span class="text-danger">*</span></label>
                            <select name="id_desa" id="select_desa" class="form-select form-select-sm" disabled required>
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-sipd px-4">
                        <i class="bi bi-save me-2"></i>Simpan Petugas
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar & Pencarian Petugas -->
        <div class="card-sipd">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i>Daftar Petugas Terdaftar</h6>

                <form method="GET" class="d-flex gap-2" style="max-width: 420px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari nama, username, kecamatan, kota, wilayah..." value="<?= htmlspecialchars($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if ($cari !== ''): ?>
                            <a href="kelola_petugas.php" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <?php if ($cari !== ''): ?>
                <div class="small text-muted mb-2">
                    Menampilkan hasil pencarian untuk: <b>"<?= htmlspecialchars($cari); ?>"</b> (<?= count($daftar_petugas); ?> data ditemukan)
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Username / NIP</th>
                            <th>Nama Petugas</th>
                            <th>Wilayah Tugas</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftar_petugas) > 0): ?>
                            <?php foreach ($daftar_petugas as $p): ?>
                                <tr>
                                    <td class="fw-semibold text-primary"><?= htmlspecialchars($p['username']); ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($p['nama_petugas']); ?></td>
                                    <td>
                                        <div class="fw-medium text-dark"><?= htmlspecialchars($p['nama_desa']); ?>, Kec. <?= htmlspecialchars($p['nama_kecamatan']); ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?= htmlspecialchars($p['jenis_wilayah'] . " " . $p['nama_kabupaten_kota'] . ", " . $p['nama_provinsi']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($p['status_aktif']): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <!-- Tombol Edit Data & Wilayah -->
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary px-3 btn-edit-petugas"
                                                title="Edit Data & Wilayah"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditPetugas"
                                                data-id="<?= $p['id_petugas']; ?>"
                                                data-username="<?= htmlspecialchars($p['username']); ?>"
                                                data-nama="<?= htmlspecialchars($p['nama_petugas']); ?>"
                                                data-status="<?= $p['status_aktif'] ? '1' : '0'; ?>"
                                                data-prov="<?= $p['id_provinsi']; ?>"
                                                data-kab="<?= $p['id_kabupaten_kota']; ?>"
                                                data-kec="<?= $p['id_kecamatan']; ?>"
                                                data-desa="<?= $p['id_desa']; ?>">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Data petugas tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Edit Petugas -->
<div class="modal fade" id="modalEditPetugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_petugas" id="edit_id_petugas">

                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Ubah Data & Penempatan Petugas
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Username / NIP <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="edit_username" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold text-secondary">Nama Lengkap Petugas <span class="text-danger">*</span></label>
                            <input type="text" name="nama_petugas" id="edit_nama_petugas" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">Status Akun <span class="text-danger">*</span></label>
                            <select name="status_aktif" id="edit_status_aktif" class="form-select form-select-sm" required>
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border">
                        <div class="small fw-bold text-dark mb-2"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Mutasi / Wilayah Tugas</div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small text-secondary mb-1">1. Provinsi</label>
                                <select id="edit_provinsi" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Provinsi --</option>
                                    <?php foreach ($provinsi_list as $prov): ?>
                                        <option value="<?= $prov['id_provinsi']; ?>"><?= htmlspecialchars($prov['nama_provinsi']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary mb-1">2. Kabupaten / Kota</label>
                                <select id="edit_kabupaten" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Kab/Kota --</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary mb-1">3. Kecamatan</label>
                                <select id="edit_kecamatan" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary mb-1">4. Desa / Kelurahan</label>
                                <select name="id_desa" id="edit_desa" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Desa/Kelurahan --</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-sipd px-3">
                        <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    async function fetchWilayah(tipe, id) {
        const res = await fetch(`ajax_wilayah.php?tipe=${tipe}&id=${id}`);
        return await res.json();
    }

    function initWilayahCascade(elProv, elKab, elKec, elDesa) {
        elProv.addEventListener('change', async function() {
            const idProv = this.value;
            elKab.innerHTML  = '<option value="">Memuat...</option>';
            elKec.innerHTML  = '<option value="">-- Pilih Kecamatan --</option>';
            elDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
            elKab.disabled = elKec.disabled = elDesa.disabled = true;

            if (!idProv) {
                elKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
                return;
            }

            const list = await fetchWilayah('kabupaten', idProv);
            elKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
            list.forEach(k => elKab.add(new Option(`${k.jenis_wilayah} ${k.nama_kabupaten_kota}`, k.id_kabupaten_kota)));
            elKab.disabled = false;
        });

        elKab.addEventListener('change', async function() {
            const idKab = this.value;
            elKec.innerHTML  = '<option value="">Memuat...</option>';
            elDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
            elKec.disabled = elDesa.disabled = true;

            if (!idKab) {
                elKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                return;
            }

            const list = await fetchWilayah('kecamatan', idKab);
            elKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            list.forEach(kc => elKec.add(new Option(kc.nama_kecamatan, kc.id_kecamatan)));
            elKec.disabled = false;
        });

        elKec.addEventListener('change', async function() {
            const idKec = this.value;
            elDesa.innerHTML = '<option value="">Memuat...</option>';
            elDesa.disabled  = true;

            if (!idKec) {
                elDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
                return;
            }

            const list = await fetchWilayah('desa', idKec);
            elDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
            list.forEach(d => elDesa.add(new Option(d.nama_desa, d.id_desa)));
            elDesa.disabled = false;
        });
    }

    // Inisialisasi Form Tambah
    initWilayahCascade(
        document.getElementById('select_provinsi'),
        document.getElementById('select_kabupaten'),
        document.getElementById('select_kecamatan'),
        document.getElementById('select_desa')
    );

    // Inisialisasi Modal Edit
    const editProv = document.getElementById('edit_provinsi');
    const editKab  = document.getElementById('edit_kabupaten');
    const editKec  = document.getElementById('edit_kecamatan');
    const editDesa = document.getElementById('edit_desa');
    initWilayahCascade(editProv, editKab, editKec, editDesa);

    // Pre-fill otomatis secara berurutan saat tombol Edit diklik
    document.querySelectorAll('.btn-edit-petugas').forEach(btn => {
        btn.addEventListener('click', async function() {
            const d = this.dataset;
            document.getElementById('edit_id_petugas').value   = d.id;
            document.getElementById('edit_username').value     = d.username;
            document.getElementById('edit_nama_petugas').value = d.nama;
            document.getElementById('edit_status_aktif').value = d.status;

            editProv.value = d.prov;

            const kabList = await fetchWilayah('kabupaten', d.prov);
            editKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
            kabList.forEach(k => editKab.add(new Option(`${k.jenis_wilayah} ${k.nama_kabupaten_kota}`, k.id_kabupaten_kota)));
            editKab.value = d.kab;
            editKab.disabled = false;

            const kecList = await fetchWilayah('kecamatan', d.kab);
            editKec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            kecList.forEach(kc => editKec.add(new Option(kc.nama_kecamatan, kc.id_kecamatan)));
            editKec.value = d.kec;
            editKec.disabled = false;

            const desaList = await fetchWilayah('desa', d.kec);
            editDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
            desaList.forEach(ds => editDesa.add(new Option(ds.nama_desa, ds.id_desa)));
            editDesa.value = d.desa;
            editDesa.disabled = false;
        });
    });
</script>

</body>
</html>