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
            <li><a href="<?php echo e(route('admin.petugas.index')); ?>" class="active"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="<?php echo e(url('/admin/pengguna')); ?>"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="<?php echo e(url('/admin/wilayah')); ?>"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
            <li><a href="<?php echo e(route('admin.jenis-bencana.index')); ?>"><i class="bi bi-exclamation-octagon"></i> Jenis Bencana</a></li>
            <li><a href="<?php echo e(url('/admin/sekolah')); ?>"><i class="bi bi-building"></i> Data Sekolah</a></li>
            <li><a href="<?php echo e(route('riwayat.index')); ?>"><i class="bi bi-clock-history"></i> Riwayat Laporan</a></li>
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
            <h4 class="fw-bold text-dark mb-1">Pengelolaan Data Petugas</h4>
            <p class="text-muted small mb-0">Daftarkan petugas penanganan bencana, atur status keaktifan, serta mutasi wilayah tugas.</p>
        </div>

        <!-- Form Pendaftaran Petugas -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Daftarkan Petugas Baru</h6>

            <?php if(session('success')): ?>
                <div class="alert alert-success py-2 small"><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.petugas.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Username / NIP Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="<?php echo e(old('username')); ?>" class="form-control" placeholder="Contoh: 198804122026011001 atau petugas_lengkong" required>
                        <div class="form-text" style="font-size: 0.72rem;">Digunakan sebagai Username sekaligus Password awal petugas.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Petugas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_petugas" value="<?php echo e(old('nama_petugas')); ?>" class="form-control" placeholder="Masukkan nama lengkap beserta gelar (jika ada)" required>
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
                                <?php $__currentLoopData = $provinsi_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prov->id_provinsi); ?>"><?php echo e($prov->nama_provinsi); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

                <form method="GET" action="<?php echo e(route('admin.petugas.index')); ?>" class="d-flex gap-2" style="max-width: 420px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari nama, username, kecamatan, kota, wilayah..." value="<?php echo e($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if($cari !== ''): ?>
                            <a href="<?php echo e(route('admin.petugas.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <?php if($cari !== ''): ?>
                <div class="small text-muted mb-2">
                    Menampilkan hasil pencarian untuk: <b>"<?php echo e($cari); ?>"</b> (<?php echo e(count($daftar_petugas)); ?> data ditemukan)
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
                        <?php $__empty_1 = true; $__currentLoopData = $daftar_petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold text-primary"><?php echo e($p->username); ?></td>
                                <td class="fw-semibold text-dark"><?php echo e($p->nama_petugas); ?></td>
                                <td>
                                    <div class="fw-medium text-dark"><?php echo e($p->nama_desa); ?>, Kec. <?php echo e($p->nama_kecamatan); ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <?php echo e($p->jenis_wilayah); ?> <?php echo e($p->nama_kabupaten_kota); ?>, <?php echo e($p->nama_provinsi); ?>

                                    </div>
                                </td>
                                <td>
                                    <?php if($p->status_aktif): ?>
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
                                    <!-- Tombol Reset Password -->
                                    <form method="POST" action="<?php echo e(route('admin.petugas.reset', $p->id_petugas)); ?>" class="d-inline" onsubmit="return confirm('Reset password petugas <?php echo e($p->nama_petugas); ?> agar sama dengan username-nya?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-warning px-2" title="Reset Password ke Username">
                                            <i class="bi bi-key"></i>
                                        </button>
                                    </form>

                                    <!-- Tombol Edit Data & Wilayah -->
                                    <!-- Tombol Edit Data & Wilayah -->
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary px-3 btn-edit-petugas"
                                            title="Edit Data & Wilayah"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditPetugas"
                                            data-id="<?php echo e($p->id_petugas); ?>"
                                            data-username="<?php echo e($p->username); ?>"
                                            data-nama="<?php echo e($p->nama_petugas); ?>"
                                            data-status="<?php echo e($p->status_aktif ? '1' : '0'); ?>"
                                            data-prov="<?php echo e($p->id_provinsi); ?>"
                                            data-kab="<?php echo e($p->id_kabupaten_kota); ?>"
                                            data-kec="<?php echo e($p->id_kecamatan); ?>"
                                            data-desa="<?php echo e($p->id_desa); ?>">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </button>

                                    <!-- Tombol Hapus Petugas -->
                                    <form method="POST" action="<?php echo e(route('admin.petugas.destroy', $p->id_petugas)); ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus permanen petugas <?php echo e($p->nama_petugas); ?> (<?php echo e($p->username); ?>)?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Hapus Petugas">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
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
            <form method="POST" id="formEditPetugas">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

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
                                    <?php $__currentLoopData = $provinsi_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($prov->id_provinsi); ?>"><?php echo e($prov->nama_provinsi); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    const updatePetugasBaseUrl = "<?php echo e(url('/admin/petugas')); ?>";

    async function fetchWilayah(tipe, id) {
        const res = await fetch(`${ajaxWilayahUrl}?tipe=${tipe}&id=${id}`);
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

    initWilayahCascade(
        document.getElementById('select_provinsi'),
        document.getElementById('select_kabupaten'),
        document.getElementById('select_kecamatan'),
        document.getElementById('select_desa')
    );

    const editProv = document.getElementById('edit_provinsi');
    const editKab  = document.getElementById('edit_kabupaten');
    const editKec  = document.getElementById('edit_kecamatan');
    const editDesa = document.getElementById('edit_desa');
    initWilayahCascade(editProv, editKab, editKec, editDesa);

    document.querySelectorAll('.btn-edit-petugas').forEach(btn => {
        btn.addEventListener('click', async function() {
            const d = this.dataset;
            document.getElementById('formEditPetugas').action  = `${updatePetugasBaseUrl}/${d.id}`;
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
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/admin/petugas/index.blade.php ENDPATH**/ ?>