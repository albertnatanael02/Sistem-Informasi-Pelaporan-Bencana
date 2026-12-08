<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Sekolah - SIPD Bencana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { width: 260px; min-height: 100vh; background: #0f294a; color: #fff; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; justify-content: space-between; z-index: 1000; }
        .sidebar-brand { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 12px; }
        .brand-icon { width: 38px; height: 38px; background: #e65100; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .nav-menu { list-style: none; padding: 15px 12px; margin: 0; }
        .nav-menu li { margin-bottom: 5px; }
        .nav-menu a { display: flex; align-items: center; gap: 12px; padding: 11px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 0.92rem; transition: 0.2s; }
        .nav-menu a:hover, .nav-menu a.active { background: #1d63b8; color: #fff; font-weight: 600; }
        .main-content { margin-left: 260px; padding: 24px 30px; }
        .card-panel { background: #fff; border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
        .btn-sipd { background-color: #1557a8; color: #fff; border: none; }
        .btn-sipd:hover { background-color: #0f4385; color: #fff; }
        .table thead th { background-color: #f8fafc; color: #475569; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.03em; border-bottom: 2px solid #e2e8f0; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div>
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-exclamation-triangle-fill text-white"></i></div>
            <div>
                <div class="fw-bold" style="font-size: 1rem;">SIPD Bencana</div>
                <div style="font-size: 0.72rem; color: #94a3b8;">Sistem Informasi Pelaporan & Penanganan Bencana</div>
            </div>
        </div>
        <ul class="nav-menu">
            <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-house-door"></i> Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.petugas.index')); ?>"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="<?php echo e(route('admin.masyarakat.index')); ?>"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="<?php echo e(route('admin.wilayah.index')); ?>"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
            <li><a href="<?php echo e(route('admin.jenis-bencana.index')); ?>"><i class="bi bi-exclamation-octagon"></i> Jenis Bencana</a></li>
            <li><a href="<?php echo e(route('admin.sekolah.index')); ?>" class="active"><i class="bi bi-building"></i> Data Sekolah</a></li>
            <li><a href="<?php echo e(route('riwayat.index')); ?>"><i class="bi bi-clock-history"></i> Riwayat Laporan</a></li>
        </ul>
    </div>
    <div class="p-3 border-top border-secondary border-opacity-25">
        <div class="small text-secondary">Hak Akses Sistem</div>
        <div class="small fw-semibold text-info mb-2"><i class="bi bi-shield-check"></i> Administrator Pusat</div>
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </div>
</aside>

<main class="main-content">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Master Data Sekolah</h4>
            <p class="text-muted small mb-0">Kelola daftar sekolah terdaftar untuk pelaporan kejadian khusus (seperti Kasus MBG).</p>
        </div>
        
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

            <?php if(session('import_errors') && count(session('import_errors')) > 0): ?>
                <ul class="mb-0 mt-2 small">
                    <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <ul class="mb-0 small">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Sekolah Manual -->
    <div class="card card-panel p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Data Sekolah Manual</h6>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Total Terdaftar: <?php echo e($totalSekolah); ?> Sekolah</span>
        </div>
        <form action="<?php echo e(route('admin.sekolah.store')); ?>" method="POST" class="row g-3">
            <?php echo csrf_field(); ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Desa / Kelurahan <span class="text-danger">*</span></label>
                <select name="id_desa" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Desa / Kelurahan --</option>
                    <?php $__currentLoopData = $desaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($desa->id_desa); ?>" <?php echo e(old('id_desa') == $desa->id_desa ? 'selected' : ''); ?>>
                            <?php echo e($desa->nama_desa); ?> - Kec. <?php echo e($desa->nama_kecamatan); ?> (<?php echo e($desa->nama_kabupaten_kota); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Nama Sekolah <span class="text-danger">*</span></label>
                <input type="text" name="nama_sekolah" class="form-control form-control-sm" placeholder="Contoh: SDN 01 Dayeuhkolot" value="<?php echo e(old('nama_sekolah')); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Alamat Lengkap Sekolah <span class="text-danger">*</span></label>
                <div class="input-group input-group-sm">
                    <input type="text" name="alamat_sekolah" class="form-control" placeholder="Contoh: Jl. Raya Dayeuhkolot No. 12" value="<?php echo e(old('alamat_sekolah')); ?>" required>
                    <button type="submit" class="btn btn-sipd px-3"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Sekolah -->
    <div class="card card-panel p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h6 class="fw-bold mb-0"><i class="bi bi-building me-2 text-primary"></i>Daftar Sekolah Terdaftar</h6>
                <span class="text-muted small">Menampilkan data sekolah beserta wilayah administratifnya.</span>
            </div>
            <form action="<?php echo e(route('admin.sekolah.index')); ?>" method="GET" class="d-flex flex-wrap gap-2">
                <select name="id_desa" class="form-select form-select-sm" style="width: 210px;" onchange="this.form.submit()">
                    <option value="">Semua Desa / Kelurahan</option>
                    <?php $__currentLoopData = $desaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($desa->id_desa); ?>" <?php echo e($idDesaFilter == $desa->id_desa ? 'selected' : ''); ?>>
                            <?php echo e($desa->nama_desa); ?> (Kec. <?php echo e($desa->nama_kecamatan); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <div class="input-group input-group-sm" style="width: 260px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama / alamat sekolah..." value="<?php echo e($search); ?>">
                    <button type="submit" class="btn btn-sipd"><i class="bi bi-search"></i></button>
                    <?php if($search !== '' || $idDesaFilter !== ''): ?>
                        <a href="<?php echo e(route('admin.sekolah.index')); ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Sekolah</th>
                        <th>Alamat Sekolah</th>
                        <th>Desa / Kecamatan</th>
                        <th>Kabupaten / Provinsi</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $sekolahList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-muted small"><?php echo e($sekolahList->firstItem() + $index); ?></td>
                            <td class="fw-semibold text-dark"><?php echo e($item->nama_sekolah); ?></td>
                            <td class="small text-secondary"><?php echo e($item->alamat_sekolah); ?></td>
                            <td>
                                <div class="fw-semibold small"><?php echo e($item->nama_desa); ?></div>
                                <div class="text-muted" style="font-size: 0.78rem;">Kec. <?php echo e($item->nama_kecamatan); ?></div>
                            </td>
                            <td>
                                <div class="small"><?php echo e($item->nama_kabupaten_kota); ?></div>
                                <div class="text-muted" style="font-size: 0.78rem;"><?php echo e($item->nama_provinsi); ?></div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-warning me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditSekolah"
                                    data-id="<?php echo e($item->id_sekolah); ?>"
                                    data-desa="<?php echo e($item->id_desa); ?>"
                                    data-nama="<?php echo e($item->nama_sekolah); ?>"
                                    data-alamat="<?php echo e($item->alamat_sekolah); ?>"
                                    onclick="isiModalEdit(this)">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?php echo e(route('admin.sekolah.destroy', $item->id_sekolah)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus sekolah <?php echo e(addslashes($item->nama_sekolah)); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-building-slash fs-4 d-block mb-1"></i>
                                Belum ada data sekolah yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            <?php echo e($sekolahList->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</main>

<!-- Modal Edit Sekolah -->
<div class="modal fade" id="modalEditSekolah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEditSekolah" method="POST" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Data Sekolah</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Desa / Kelurahan <span class="text-danger">*</span></label>
                    <select name="id_desa" id="edit_id_desa" class="form-select form-select-sm" required>
                        <?php $__currentLoopData = $desaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($desa->id_desa); ?>">
                                <?php echo e($desa->nama_desa); ?> - Kec. <?php echo e($desa->nama_kecamatan); ?> (<?php echo e($desa->nama_kabupaten_kota); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Sekolah <span class="text-danger">*</span></label>
                    <input type="text" name="nama_sekolah" id="edit_nama_sekolah" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Alamat Sekolah <span class="text-danger">*</span></label>
                    <textarea name="alamat_sekolah" id="edit_alamat_sekolah" class="form-control form-control-sm" rows="2" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-sipd px-3">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>


            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success px-3"><i class="bi bi-upload me-1"></i> Mulai Import</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function isiModalEdit(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditSekolah').action = '/admin/sekolah/' + id;
        document.getElementById('edit_id_desa').value = btn.getAttribute('data-desa');
        document.getElementById('edit_nama_sekolah').value = btn.getAttribute('data-nama');
        document.getElementById('edit_alamat_sekolah').value = btn.getAttribute('data-alamat');
    }
</script>
</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/admin/sekolah/index.blade.php ENDPATH**/ ?>