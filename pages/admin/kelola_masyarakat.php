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
        'sukses' => 'User masyarakat berhasil didaftarkan! (Password awal otomatis sama dengan NIK)',
        'edit'   => 'Data masyarakat berhasil diperbarui!',
        'reset'  => 'Password masyarakat berhasil direset kembali sesuai NIK!'
    ];
    if (isset($alert_map[$_GET['status']])) {
        $pesan = "<div class='alert alert-success py-2 small'><i class='bi bi-check-circle-fill me-2'></i>" . $alert_map[$_GET['status']] . "</div>";
    }
}

// 1. Proses Simpan Masyarakat Baru (Cukup NIK & Nama Lengkap)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? 'tambah') === 'tambah') {
    $nik             = trim($_POST['nik']);
    $nama_masyarakat = trim($_POST['nama_masyarakat']);

    $auto_username = $nik;
    $auto_password = password_hash($nik, PASSWORD_DEFAULT);

    if (empty($nik) || empty($nama_masyarakat)) {
        $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Harap lengkapi NIK dan Nama Lengkap!</div>";
    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {
        $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Format NIK tidak valid! NIK wajib terdiri dari 16 digit angka.</div>";
    } else {
        try {
            // Coba simpan tanpa id_desa (NULL) jika kolom diizinkan kosong
            $stmt = $pdo->prepare("INSERT INTO masyarakat (nama_masyarakat, username, password_hash, nik) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama_masyarakat, $auto_username, $auto_password, $nik]);

            header("Location: kelola_masyarakat.php?status=sukses");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == '23505') {
                $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Gagal: NIK <b>" . htmlspecialchars($nik) . "</b> sudah terdaftar pada akun lain!</div>";
            } elseif ($e->getCode() == '23502') {
                // Jika kolom id_desa di NeonDB bertipe NOT NULL, otomatis ambil 1 id_desa default di belakang layar
                try {
                    $default_desa = $pdo->query("SELECT id_desa FROM desa_wilayah ORDER BY id_desa ASC LIMIT 1")->fetchColumn();
                    $stmt = $pdo->prepare("INSERT INTO masyarakat (id_desa, nama_masyarakat, username, password_hash, nik) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$default_desa, $nama_masyarakat, $auto_username, $auto_password, $nik]);

                    header("Location: kelola_masyarakat.php?status=sukses");
                    exit;
                } catch (PDOException $e2) {
                    if ($e2->getCode() == '23505') {
                        $pesan = "<div class='alert alert-danger py-2 small'><i class='bi bi-exclamation-circle-fill me-2'></i>Gagal: NIK <b>" . htmlspecialchars($nik) . "</b> sudah terdaftar pada akun lain!</div>";
                    } else {
                        $pesan = "<div class='alert alert-danger py-2 small'>Terjadi kesalahan: " . htmlspecialchars($e2->getMessage()) . "</div>";
                    }
                }
            } else {
                $pesan = "<div class='alert alert-danger py-2 small'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}

// 2. Proses Edit Data Masyarakat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'edit') {
    $id_masyarakat   = (int) $_POST['id_masyarakat'];
    $nik             = trim($_POST['nik']);
    $nama_masyarakat = trim($_POST['nama_masyarakat']);

    if ($id_masyarakat <= 0 || empty($nik) || empty($nama_masyarakat)) {
        $pesan = "<div class='alert alert-danger py-2 small'>Data edit tidak lengkap!</div>";
    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {
        $pesan = "<div class='alert alert-danger py-2 small'>Format NIK tidak valid! Wajib 16 digit angka.</div>";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE masyarakat SET nik = ?, username = ?, nama_masyarakat = ? WHERE id_masyarakat = ?");
            $stmt->execute([$nik, $nik, $nama_masyarakat, $id_masyarakat]);

            header("Location: kelola_masyarakat.php?status=edit");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == '23505') {
                $pesan = "<div class='alert alert-danger py-2 small'>Gagal update: NIK <b>" . htmlspecialchars($nik) . "</b> sudah digunakan akun lain!</div>";
            } else {
                $pesan = "<div class='alert alert-danger py-2 small'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    }
}

// 3. Proses Reset Password Masyarakat (kembali ke NIK)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'reset_password') {
    $id_masyarakat = (int) $_POST['id_masyarakat'];
    $nik_target    = trim($_POST['nik_target']);

    if ($id_masyarakat > 0 && $nik_target !== '') {
        $new_hash = password_hash($nik_target, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE masyarakat SET password_hash = ? WHERE id_masyarakat = ?");
        $stmt->execute([$new_hash, $id_masyarakat]);

        header("Location: kelola_masyarakat.php?status=reset");
        exit;
    }
}

// Logika Pencarian Masyarakat (Tanpa JOIN wilayah agar ringan & mencakup semua akun)
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
if ($cari !== '') {
    $like = "%" . $cari . "%";
    $stmt_cari = $pdo->prepare("
        SELECT * FROM masyarakat
        WHERE nama_masyarakat ILIKE ? OR nik ILIKE ? OR username ILIKE ?
        ORDER BY id_masyarakat DESC
    ");
    $stmt_cari->execute([$like, $like, $like]);
    $daftar_user = $stmt_cari->fetchAll(PDO::FETCH_ASSOC);
} else {
    $daftar_user = $pdo->query("SELECT * FROM masyarakat ORDER BY id_masyarakat DESC")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Masyarakat - SIPD Bencana</title>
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
            <li><a href="kelola_petugas.php"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="kelola_masyarakat.php" class="active"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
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
            <h4 class="fw-bold text-dark mb-1">Pengelolaan Data Masyarakat (NIK)</h4>
            <p class="text-muted small mb-0">Daftarkan akun warga menggunakan 16 digit Nomor Induk Kependudukan dan nama lengkap sesuai KTP.</p>
        </div>

        <!-- Form Pendaftaran User Masyarakat (Tanpa Wilayah) -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-vcard-fill text-primary me-2"></i>Daftarkan User Masyarakat Baru</h6>
            <?= $pesan; ?>

            <form method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nomor Induk Kependudukan (NIK - 16 Digit) <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control" maxlength="16" pattern="[0-9]{16}" placeholder="Contoh: 3273021504990001" required>
                        <div class="form-text" style="font-size: 0.75rem;">Wajib 16 digit angka. Sekaligus berfungsi sebagai username & password awal login warga.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                        <input type="text" name="nama_masyarakat" class="form-control" placeholder="Masukkan nama lengkap warga" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-sipd px-4">
                        <i class="bi bi-save me-2"></i>Simpan User Masyarakat
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar & Pencarian Masyarakat -->
        <div class="card-sipd">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i>Daftar User Masyarakat Terdaftar</h6>

                <!-- Form Pencarian -->
                <form method="GET" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari NIK atau nama warga..." value="<?= htmlspecialchars($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if ($cari !== ''): ?>
                            <a href="kelola_masyarakat.php" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <?php if ($cari !== ''): ?>
                <div class="small text-muted mb-2">
                    Menampilkan hasil pencarian untuk: <b>"<?= htmlspecialchars($cari); ?>"</b> (<?= count($daftar_user); ?> data ditemukan)
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIK (Username Login)</th>
                            <th>Nama Lengkap</th>
                            <th>Status Akun</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftar_user) > 0): ?>
                            <?php $no = 1; foreach ($daftar_user as $u): ?>
                                <?php $nik_display = $u['nik'] ?? $u['username']; ?>
                                <tr>
                                    <td class="text-muted"><?= $no++; ?></td>
                                    <td class="fw-semibold text-primary"><?= htmlspecialchars($nik_display); ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($u['nama_masyarakat']); ?></td>
                                    <td>
                                        <?php if (!isset($u['status_aktif']) || $u['status_aktif']): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <!-- Tombol Edit -->
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-edit-user"
                                                title="Edit NIK / Nama"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditUser"
                                                data-id="<?= $u['id_masyarakat']; ?>"
                                                data-nik="<?= htmlspecialchars($nik_display); ?>"
                                                data-nama="<?= htmlspecialchars($u['nama_masyarakat']); ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                           
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Data user masyarakat tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Edit User Masyarakat -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_masyarakat" id="edit_id_masyarakat">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Data Masyarakat</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">NIK (16 Digit Angka) <span class="text-danger">*</span></label>
                        <input type="text" name="nik" id="edit_nik" class="form-control" maxlength="16" pattern="[0-9]{16}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                        <input type="text" name="nama_masyarakat" id="edit_nama_masyarakat" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sipd btn-sm px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id_masyarakat').value   = this.dataset.id;
            document.getElementById('edit_nik').value             = this.dataset.nik;
            document.getElementById('edit_nama_masyarakat').value = this.dataset.nama;
        });
    });
</script>

</body>
</html>