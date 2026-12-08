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
        .nav-menu a, .nav-menu button.nav-link-btn {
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
            width: 100%;
            background: transparent;
            border: none;
            text-align: left;
        }
        .nav-menu a:hover, .nav-menu button.nav-link-btn:hover {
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
            <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-house-door"></i> Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.petugas.index')); ?>"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="<?php echo e(route('admin.masyarakat.index')); ?>"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="<?php echo e(route('admin.wilayah.index')); ?>" class="active"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
            <li><a href="<?php echo e(route('admin.jenis-bencana.index')); ?>"><i class="bi bi-exclamation-octagon"></i> Jenis Bencana</a></li>
            <li><a href="<?php echo e(route('admin.sekolah.index')); ?>"><i class="bi bi-building"></i> Data Sekolah</a></li>
            <li><a href="<?php echo e(url('/admin/riwayat')); ?>"><i class="bi bi-clock-history"></i> Riwayat Laporan</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="px-3 mb-3">
            <div style="font-size: 0.72rem; color: #94A3B8;">Hak Akses Sistem</div>
            <div class="small fw-semibold text-white"><i class="bi bi-shield-check me-1 text-info"></i> Administrator Pusat</div>
        </div>
        <ul class="nav-menu p-0">
            <li>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="nav-link-btn text-danger-emphasis">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

<!-- Main Content -->
<div class="main-wrapper">
    <header class="topbar">
        <button type="button"
            class="btn btn-light border-0 bg-transparent d-flex align-items-center gap-3 text-start py-1 px-2 rounded-3"
            data-bs-toggle="modal"
            data-bs-target="#modalEditAdmin"
            title="Klik untuk edit profil & password admin">
            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold text-dark small">
                    <?php echo e(session('nama') ?? auth()->user()->nama_admin ?? 'Administrator'); ?>

                    <i class="bi bi-pencil-fill text-muted ms-1" style="font-size: 0.65rem;"></i>
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">Administrator Sistem</div>
            </div>
        </button>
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
                    <div class="fs-4 fw-bold text-dark"><?php echo e(number_format($stat_prov)); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Kabupaten / Kota</div>
                    <div class="fs-4 fw-bold text-dark"><?php echo e(number_format($stat_kab)); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Kecamatan</div>
                    <div class="fs-4 fw-bold text-dark"><?php echo e(number_format($stat_kec)); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-sipd py-3 px-3">
                    <div class="text-muted small">Desa / Kelurahan</div>
                    <div class="fs-4 fw-bold text-primary"><?php echo e(number_format($stat_desa)); ?></div>
                </div>
            </div>
        </div>

        <!-- Form Tambah Wilayah Bertingkat (4 Tab) -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Wilayah Baru (Pemekaran / Manual)</h6>

            <?php if(session('success')): ?>
                <div class="alert alert-success py-2 small"><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('warning')): ?>
                <div class="alert alert-warning py-2 small"><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('warning')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?></div>
            <?php endif; ?>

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
                    <form method="POST" action="<?php echo e(route('admin.wilayah.provinsi.store')); ?>" class="row g-3 align-items-end">
                        <?php echo csrf_field(); ?>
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
                    <form method="POST" action="<?php echo e(route('admin.wilayah.kabupaten.store')); ?>" class="row g-3 align-items-end">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Pilih Provinsi <span class="text-danger">*</span></label>
                            <select name="id_provinsi" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php $__currentLoopData = $provinsi_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prov->id_provinsi); ?>"><?php echo e($prov->nama_provinsi); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <form method="POST" action="<?php echo e(route('admin.wilayah.kecamatan.store')); ?>" class="row g-3 align-items-end">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">1. Provinsi <span class="text-danger">*</span></label>
                            <select id="kec_prov" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php $__currentLoopData = $provinsi_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prov->id_provinsi); ?>"><?php echo e($prov->nama_provinsi); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <form method="POST" action="<?php echo e(route('admin.wilayah.desa.store')); ?>" class="row g-3 align-items-end">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">1. Provinsi <span class="text-danger">*</span></label>
                            <select id="desa_prov" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                <?php $__currentLoopData = $provinsi_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prov->id_provinsi); ?>"><?php echo e($prov->nama_provinsi); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <?php echo e(($cari === '') ? 'Menampilkan wilayah dengan petugas aktif & penambahan terbaru.' : 'Hasil pencarian wilayah (maks. 50 data teratas).'); ?>

                    </div>
                </div>

                <form method="GET" action="<?php echo e(route('admin.wilayah.index')); ?>" class="d-flex gap-2" style="max-width: 420px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari desa, kecamatan, kota, atau provinsi..." value="<?php echo e($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if($cari !== ''): ?>
                            <a href="<?php echo e(route('admin.wilayah.index')); ?>" class="btn btn-outline-secondary">Reset</a>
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
                        <?php $__empty_1 = true; $__currentLoopData = $daftar_wilayah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold text-dark"><?php echo e($w->nama_desa); ?></td>
                                <td>Kec. <?php echo e($w->nama_kecamatan); ?></td>
                                <td><?php echo e($w->jenis_wilayah); ?> <?php echo e($w->nama_kabupaten_kota); ?></td>
                                <td><?php echo e($w->nama_provinsi); ?></td>
                                <td class="text-center">
                                    <?php if($w->jumlah_petugas > 0): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                            <?php echo e($w->jumlah_petugas); ?> Petugas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">Kosong</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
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
<!-- Modal Edit Profil Administrator -->
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="<?php echo e(route('admin.profile.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="bi bi-person-gear text-primary me-2"></i>Edit Profil Administrator
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Administrator <span class="text-danger">*</span></label>
                        <input type="text" name="nama_admin" class="form-control form-control-sm"
                               value="<?php echo e(session('nama') ?? auth()->user()->nama_admin ?? 'Administrator'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Username Login <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control form-control-sm"
                               value="<?php echo e(session('username') ?? auth()->user()->username ?? 'admin'); ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" name="password_baru" class="form-control form-control-sm"
                               placeholder="Kosongkan jika tidak ingin mengganti password">
                        <div class="form-text" style="font-size: 0.72rem;">Minimal 6 karakter jika ingin mengubah password.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-sipd px-3">
                        <i class="bi bi-check-lg me-1"></i>Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

    
    const ajaxWilayahUrl = "<?php echo e(route('admin.ajax.wilayah')); ?>";

    async function fetchWilayah(tipe, id) {
        const res = await fetch(`${ajaxWilayahUrl}?tipe=${tipe}&id=${id}`);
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
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/admin/wilayah/index.blade.php ENDPATH**/ ?>