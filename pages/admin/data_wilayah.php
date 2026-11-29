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
        'prov_ok' => 'Provinsi baru berhasil ditambahkan ke database!',
        'kab_ok'  => 'Kabupaten/Kota baru berhasil ditambahkan ke database!',
        'kec_ok'  => 'Kecamatan baru berhasil ditambahkan ke database!',
        'desa_ok' => 'Desa/Kelurahan baru berhasil ditambahkan ke database!'
    ];
    if (isset($alert_map[$_GET['status']])) {
        $pesan = "<div class='alert alert-success py-2 small'><i class='bi bi-check-circle-fill me-2'></i>" . $alert_map[$_GET['status']] . "</div>";
    }
}

// 1. Proses Tambah Provinsi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_provinsi') {
    $nama_provinsi = trim($_POST['nama_provinsi']);
    if ($nama_provinsi === '') {
        $pesan = "<div class='alert alert-danger py-2 small'>Nama provinsi tidak boleh kosong!</div>";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM provinsi WHERE nama_provinsi ILIKE ?");
        $cek->execute([$nama_provinsi]);
        if ($cek->fetchColumn() > 0) {
            $pesan = "<div class='alert alert-warning py-2 small'><i class='bi bi-exclamation-triangle-fill me-2'></i>Provinsi <b>" . htmlspecialchars($nama_provinsi) . "</b> sudah terdaftar!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO provinsi (nama_provinsi) VALUES (?)");
            $stmt->execute([$nama_provinsi]);
            header("Location: data_wilayah.php?status=prov_ok");
            exit;
        }
    }
}

// 2. Proses Tambah Kabupaten / Kota
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_kabupaten') {
    $id_provinsi   = (int) $_POST['id_provinsi'];
    $jenis_wilayah = trim($_POST['jenis_wilayah']);
    $nama_kab      = trim($_POST['nama_kabupaten_kota']);

    if ($id_provinsi <= 0 || !in_array($jenis_wilayah, ['Kabupaten', 'Kota']) || $nama_kab === '') {
        $pesan = "<div class='alert alert-danger py-2 small'>Harap lengkapi Provinsi, Jenis Wilayah, dan Nama Kabupaten/Kota!</div>";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM kabupaten_kota WHERE id_provinsi = ? AND jenis_wilayah = ? AND nama_kabupaten_kota ILIKE ?");
        $cek->execute([$id_provinsi, $jenis_wilayah, $nama_kab]);
        if ($cek->fetchColumn() > 0) {
            $pesan = "<div class='alert alert-warning py-2 small'><i class='bi bi-exclamation-triangle-fill me-2'></i><b>" . htmlspecialchars($jenis_wilayah . " " . $nama_kab) . "</b> sudah terdaftar di provinsi tersebut!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO kabupaten_kota (id_provinsi, jenis_wilayah, nama_kabupaten_kota) VALUES (?, ?, ?)");
            $stmt->execute([$id_provinsi, $jenis_wilayah, $nama_kab]);
            header("Location: data_wilayah.php?status=kab_ok");
            exit;
        }
    }
}

// 3. Proses Tambah Kecamatan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_kecamatan') {
    $id_kabupaten_kota = (int) $_POST['id_kabupaten_kota'];
    $nama_kecamatan    = trim($_POST['nama_kecamatan']);

    if ($id_kabupaten_kota <= 0 || $nama_kecamatan === '') {
        $pesan = "<div class='alert alert-danger py-2 small'>Harap pilih Kabupaten/Kota dan isi Nama Kecamatan!</div>";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM kecamatan WHERE id_kabupaten_kota = ? AND nama_kecamatan ILIKE ?");
        $cek->execute([$id_kabupaten_kota, $nama_kecamatan]);
        if ($cek->fetchColumn() > 0) {
            $pesan = "<div class='alert alert-warning py-2 small'><i class='bi bi-exclamation-triangle-fill me-2'></i>Kecamatan <b>" . htmlspecialchars($nama_kecamatan) . "</b> sudah terdaftar di Kab/Kota tersebut!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO kecamatan (id_kabupaten_kota, nama_kecamatan) VALUES (?, ?)");
            $stmt->execute([$id_kabupaten_kota, $nama_kecamatan]);
            header("Location: data_wilayah.php?status=kec_ok");
            exit;
        }
    }
}

// 4. Proses Tambah Desa / Kelurahan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_desa') {
    $id_kecamatan = (int) $_POST['id_kecamatan'];
    $nama_desa    = trim($_POST['nama_desa']);

    if ($id_kecamatan <= 0 || $nama_desa === '') {
        $pesan = "<div class='alert alert-danger py-2 small'>Harap pilih Kecamatan dan isi Nama Desa/Kelurahan!</div>";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM desa_wilayah WHERE id_kecamatan = ? AND nama_desa ILIKE ?");
        $cek->execute([$id_kecamatan, $nama_desa]);
        if ($cek->fetchColumn() > 0) {
            $pesan = "<div class='alert alert-warning py-2 small'><i class='bi bi-exclamation-triangle-fill me-2'></i>Desa/Kelurahan <b>" . htmlspecialchars($nama_desa) . "</b> sudah terdaftar di Kecamatan tersebut!</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO desa_wilayah (id_kecamatan, nama_desa) VALUES (?, ?)");
            $stmt->execute([$id_kecamatan, $nama_desa]);
            header("Location: data_wilayah.php?status=desa_ok");
            exit;
        }
    }
}

// Statistik Ringkas Wilayah
$stat_prov = $pdo->query("SELECT COUNT(*) FROM provinsi")->fetchColumn();
$stat_kab  = $pdo->query("SELECT COUNT(*) FROM kabupaten_kota")->fetchColumn();
$stat_kec  = $pdo->query("SELECT COUNT(*) FROM kecamatan")->fetchColumn();
$stat_desa = $pdo->query("SELECT COUNT(*) FROM desa_wilayah")->fetchColumn();

// Daftar Provinsi (untuk dropdown awal)
$provinsi_list = $pdo->query("SELECT * FROM provinsi ORDER BY nama_provinsi ASC")->fetchAll(PDO::FETCH_ASSOC);

// Pencarian Wilayah (Limit 50 agar tetap super cepat meski 80rb+ desa)
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
if ($cari !== '') {
    $like = "%" . $cari . "%";
    $stmt_wil = $pdo->prepare("
        SELECT d.id_desa, d.nama_desa, kec.nama_kecamatan, kab.jenis_wilayah, kab.nama_kabupaten_kota, prov.nama_provinsi,
               COUNT(p.id_petugas) AS jumlah_petugas
        FROM desa_wilayah d
        JOIN kecamatan kec ON d.id_kecamatan = kec.id_kecamatan
        JOIN kabupaten_kota kab ON kec.id_kabupaten_kota = kab.id_kabupaten_kota
        JOIN provinsi prov ON kab.id_provinsi = prov.id_provinsi
        LEFT JOIN petugas p ON p.id_desa = d.id_desa AND p.status_aktif = TRUE
        WHERE d.nama_desa ILIKE ?
           OR kec.nama_kecamatan ILIKE ?
           OR kab.nama_kabupaten_kota ILIKE ?
           OR prov.nama_provinsi ILIKE ?
        GROUP BY d.id_desa, d.nama_desa, kec.nama_kecamatan, kab.jenis_wilayah, kab.nama_kabupaten_kota, prov.nama_provinsi
        ORDER BY d.id_desa DESC
        LIMIT 50
    ");
    $stmt_wil->execute([$like, $like, $like, $like]);
    $daftar_wilayah = $stmt_wil->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Default: tampilkan wilayah yang sudah memiliki petugas aktif + wilayah terbaru ditambahkan
    $daftar_wilayah = $pdo->query("
        SELECT d.id_desa, d.nama_desa, kec.nama_kecamatan, kab.jenis_wilayah, kab.nama_kabupaten_kota, prov.nama_provinsi,
               COUNT(p.id_petugas) AS jumlah_petugas
        FROM desa_wilayah d
        JOIN kecamatan kec ON d.id_kecamatan = kec.id_kecamatan
        JOIN kabupaten_kota kab ON kec.id_kabupaten_kota = kab.id_kabupaten_kota
        JOIN provinsi prov ON kab.id_provinsi = prov.id_provinsi
        LEFT JOIN petugas p ON p.id_desa = d.id_desa AND p.status_aktif = TRUE
        GROUP BY d.id_desa, d.nama_desa, kec.nama_kecamatan, kab.jenis_wilayah, kab.nama_kabupaten_kota, prov.nama_provinsi
        ORDER BY COUNT(p.id_petugas) DESC, d.id_desa DESC
        LIMIT 25
    ")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wilayah Administratif - SIPD Bencana</title>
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
        .nav-pills .nav-link {
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 8px;
        }
        .nav-pills .nav-link.active {
            background-color: #1565C0;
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
            <li><a href="kelola_masyarakat.php"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="data_wilayah.php" class="active"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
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
            <h4 class="fw-bold text-dark mb-1">Master Data Wilayah Administratif</h4>
            <p class="text-muted small mb-0">Kelola data pemekaran wilayah (Provinsi, Kabupaten/Kota, Kecamatan, Desa) serta pantau cakupan petugas.</p>
        </div>

        <!-- Ringkasan 4 Tingkatan Wilayah -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Provinsi</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stat_prov); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Kabupaten / Kota</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stat_kab); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Kecamatan</div>
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stat_kec); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Desa / Kelurahan</div>
                    <div class="fs-4 fw-bold text-primary"><?= number_format($stat_desa); ?></div>
                </div>
            </div>
        </div>

        <!-- Form Tambah Wilayah Bertingkat (4 Tab) -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Wilayah Baru (Pemekaran / Manual)</h6>
            <?= $pesan; ?>

            <ul class="nav nav-pills bg-light p-2 rounded-3 border mb-3 gap-1" id="tabWilayah" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pane-prov" type="button">1. Provinsi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pane-kab" type="button">2. Kabupaten / Kota</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pane-kec" type="button">3. Kecamatan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pane-desa" type="button">4. Desa / Kelurahan</button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Tab 1: Tambah Provinsi -->
                <div class="tab-pane fade show active" id="pane-prov">
                    <form method="POST" class="row g-3 align-items-end">
                        <input type="hidden" name="aksi" value="tambah_provinsi">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold text-secondary">Nama Provinsi Baru <span class="text-danger">*</span></label>
                            <input type="text" name="nama_provinsi" class="form-control" placeholder="Contoh: Papua Selatan" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-sipd w-100"><i class="bi bi-save me-2"></i>Simpan Provinsi</button>
                        </div>
                    </form>
                </div>

                <!-- Tab 2: Tambah Kabupaten / Kota -->
                <div class="tab-pane fade" id="pane-kab">
                    <form method="POST" class="row g-3 align-items-end">
                        <input type="hidden" name="aksi" value="tambah_kabupaten">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Pilih Provinsi <span class="text-danger">*</span></label>
                            <select name="id_provinsi" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php foreach ($provinsi_list as $prov): ?>
                                    <option value="<?= $prov['id_provinsi']; ?>"><?= htmlspecialchars($prov['nama_provinsi']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold text-secondary">Jenis <span class="text-danger">*</span></label>
                            <select name="jenis_wilayah" class="form-select" required>
                                <option value="Kabupaten">Kabupaten</option>
                                <option value="Kota">Kota</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Nama Kab/Kota <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kabupaten_kota" class="form-control" placeholder="Contoh: Bandung Barat" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sipd w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                        </div>
                    </form>
                </div>

                <!-- Tab 3: Tambah Kecamatan -->
                <div class="tab-pane fade" id="pane-kec">
                    <form method="POST" class="row g-3 align-items-end">
                        <input type="hidden" name="aksi" value="tambah_kecamatan">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">1. Provinsi <span class="text-danger">*</span></label>
                            <select id="kec_prov" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php foreach ($provinsi_list as $prov): ?>
                                    <option value="<?= $prov['id_provinsi']; ?>"><?= htmlspecialchars($prov['nama_provinsi']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">2. Kabupaten/Kota <span class="text-danger">*</span></label>
                            <select name="id_kabupaten_kota" id="kec_kab" class="form-select" disabled required>
                                <option value="">-- Pilih Kab/Kota --</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Nama Kecamatan Baru <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kecamatan" class="form-control" placeholder="Contoh: Lengkong" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sipd w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                        </div>
                    </form>
                </div>

                <!-- Tab 4: Tambah Desa / Kelurahan -->
                <div class="tab-pane fade" id="pane-desa">
                    <form method="POST" class="row g-3 align-items-end">
                        <input type="hidden" name="aksi" value="tambah_desa">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">1. Provinsi <span class="text-danger">*</span></label>
                            <select id="desa_prov" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php foreach ($provinsi_list as $prov): ?>
                                    <option value="<?= $prov['id_provinsi']; ?>"><?= htmlspecialchars($prov['nama_provinsi']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">2. Kab/Kota <span class="text-danger">*</span></label>
                            <select id="desa_kab" class="form-select" disabled required>
                                <option value="">-- Pilih Kab/Kota --</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold text-secondary">3. Kecamatan <span class="text-danger">*</span></label>
                            <select name="id_kecamatan" id="desa_kec" class="form-select" disabled required>
                                <option value="">-- Pilih Kec --</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold text-secondary">Nama Desa/Kel <span class="text-danger">*</span></label>
                            <input type="text" name="nama_desa" class="form-control" placeholder="Contoh: Cikawao" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sipd w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Pencarian Wilayah & Sebaran Petugas -->
        <div class="card-sipd">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-search text-primary me-2"></i>Cek Wilayah & Sebaran Petugas</h6>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <?= ($cari === '') ? 'Menampilkan wilayah dengan petugas aktif & penambahan terbaru.' : 'Hasil pencarian wilayah (maks. 50 data teratas).'; ?>
                    </div>
                </div>

                <form method="GET" class="d-flex gap-2" style="max-width: 420px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari desa, kecamatan, kota, atau provinsi..." value="<?= htmlspecialchars($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if ($cari !== ''): ?>
                            <a href="data_wilayah.php" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Desa / Kelurahan</th>
                            <th>Kecamatan</th>
                            <th>Kabupaten / Kota</th>
                            <th>Provinsi</th>
                            <th class="text-center">Petugas Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($daftar_wilayah) > 0): ?>
                            <?php foreach ($daftar_wilayah as $w): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($w['nama_desa']); ?></td>
                                    <td>Kec. <?= htmlspecialchars($w['nama_kecamatan']); ?></td>
                                    <td><?= htmlspecialchars($w['jenis_wilayah'] . " " . $w['nama_kabupaten_kota']); ?></td>
                                    <td><?= htmlspecialchars($w['nama_provinsi']); ?></td>
                                    <td class="text-center">
                                        <?php if ($w['jumlah_petugas'] > 0): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                                <?= $w['jumlah_petugas']; ?> Petugas
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">Kosong</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Wilayah tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    async function fetchWilayah(tipe, id) {
        const res = await fetch(`ajax_wilayah.php?tipe=${tipe}&id=${id}`);
        return await res.json();
    }

    // Cascade untuk Tab 3 (Tambah Kecamatan)
    const kecProv = document.getElementById('kec_prov');
    const kecKab  = document.getElementById('kec_kab');
    kecProv.addEventListener('change', async function() {
        kecKab.innerHTML = '<option value="">Memuat...</option>';
        kecKab.disabled = true;
        if (!this.value) { kecKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>'; return; }
        const list = await fetchWilayah('kabupaten', this.value);
        kecKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
        list.forEach(k => kecKab.add(new Option(`${k.jenis_wilayah} ${k.nama_kabupaten_kota}`, k.id_kabupaten_kota)));
        kecKab.disabled = false;
    });

    // Cascade untuk Tab 4 (Tambah Desa/Kelurahan)
    const desaProv = document.getElementById('desa_prov');
    const desaKab  = document.getElementById('desa_kab');
    const desaKec  = document.getElementById('desa_kec');

    desaProv.addEventListener('change', async function() {
        desaKab.innerHTML = '<option value="">Memuat...</option>';
        desaKec.innerHTML = '<option value="">-- Pilih Kec --</option>';
        desaKab.disabled = desaKec.disabled = true;
        if (!this.value) { desaKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>'; return; }
        const list = await fetchWilayah('kabupaten', this.value);
        desaKab.innerHTML = '<option value="">-- Pilih Kab/Kota --</option>';
        list.forEach(k => desaKab.add(new Option(`${k.jenis_wilayah} ${k.nama_kabupaten_kota}`, k.id_kabupaten_kota)));
        desaKab.disabled = false;
    });

    desaKab.addEventListener('change', async function() {
        desaKec.innerHTML = '<option value="">Memuat...</option>';
        desaKec.disabled = true;
        if (!this.value) { desaKec.innerHTML = '<option value="">-- Pilih Kec --</option>'; return; }
        const list = await fetchWilayah('kecamatan', this.value);
        desaKec.innerHTML = '<option value="">-- Pilih Kec --</option>';
        list.forEach(kc => desaKec.add(new Option(kc.nama_kecamatan, kc.id_kecamatan)));
        desaKec.disabled = false;
    });
</script>

</body>
</html>