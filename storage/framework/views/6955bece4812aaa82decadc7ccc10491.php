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
            <li><a href="<?php echo e(route('admin.petugas.index')); ?>"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="<?php echo e(route('admin.masyarakat.index')); ?>" class="active"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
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
            <h4 class="fw-bold text-dark mb-1">Pengelolaan Data Masyarakat (NIK)</h4>
            <p class="text-muted small mb-0">Daftarkan akun warga menggunakan 16 digit Nomor Induk Kependudukan dan nama lengkap sesuai KTP.</p>
        </div>

        <!-- Form Pendaftaran User Masyarakat -->
        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-vcard-fill text-primary me-2"></i>Daftarkan User Masyarakat Baru</h6>

            <?php if(session('success')): ?>
                <div class="alert alert-success py-2 small"><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.masyarakat.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nomor Induk Kependudukan (NIK - 16 Digit) <span class="text-danger">*</span></label>
                        <input type="text" name="nik" value="<?php echo e(old('nik')); ?>" class="form-control" maxlength="16" pattern="[0-9]{16}" placeholder="Contoh: 3273021504990001" required>
                        <div class="form-text" style="font-size: 0.75rem;">Wajib 16 digit angka. Sekaligus berfungsi sebagai username & password awal login warga.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                        <input type="text" name="nama_masyarakat" value="<?php echo e(old('nama_masyarakat')); ?>" class="form-control" placeholder="Masukkan nama lengkap warga" required>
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

                <form method="GET" action="<?php echo e(route('admin.masyarakat.index')); ?>" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari NIK atau nama warga..." value="<?php echo e($cari); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if($cari !== ''): ?>
                            <a href="<?php echo e(route('admin.masyarakat.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <?php if($cari !== ''): ?>
                <div class="small text-muted mb-2">
                    Menampilkan hasil pencarian untuk: <b>"<?php echo e($cari); ?>"</b> (<?php echo e(count($daftar_user)); ?> data ditemukan)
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
                        <?php $__empty_1 = true; $__currentLoopData = $daftar_user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $nik_display = $u->nik ?? $u->username; ?>
                            <tr>
                                <td class="text-muted"><?php echo e($index + 1); ?></td>
                                <td class="fw-semibold text-primary"><?php echo e($nik_display); ?></td>
                                <td class="fw-semibold text-dark"><?php echo e($u->nama_masyarakat); ?></td>
                                <td>
                                    <?php if(!isset($u->status_aktif) || $u->status_aktif): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <!-- Tombol Reset Password ke NIK -->
                                        <form method="POST" action="<?php echo e(route('admin.masyarakat.reset', $u->id_masyarakat)); ?>" class="d-inline" onsubmit="return confirm('Reset password warga <?php echo e($u->nama_masyarakat); ?> agar sama dengan NIK-nya?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Reset Password ke NIK">
                                                <i class="bi bi-key"></i>
                                            </button>
                                        </form>

                                        <!-- Tombol Edit -->
                                        <!-- Tombol Edit -->
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit-user"
                                            title="Edit NIK / Nama"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditUser"
                                            data-id="<?php echo e($u->id_masyarakat); ?>"
                                            data-nik="<?php echo e($nik_display); ?>"
                                            data-nama="<?php echo e($u->nama_masyarakat); ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <!-- Tombol Hapus Masyarakat -->
                                        <form method="POST" action="<?php echo e(route('admin.masyarakat.destroy', $u->id_masyarakat)); ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus permanen akun warga <?php echo e($u->nama_masyarakat); ?> (<?php echo e($nik_display); ?>)?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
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
            <form method="POST" id="formEditUser">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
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
    const updateUserBaseUrl = "<?php echo e(url('/admin/pengguna')); ?>";

    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('formEditUser').action        = `${updateUserBaseUrl}/${this.dataset.id}`;
            document.getElementById('edit_nik').value             = this.dataset.nik;
            document.getElementById('edit_nama_masyarakat').value = this.dataset.nama;
        });
    });
</script>

</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/admin/pengguna/aturpengguna.blade.php ENDPATH**/ ?>