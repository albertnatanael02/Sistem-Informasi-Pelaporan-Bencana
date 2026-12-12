<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Bencana - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/masyarakat/buat-laporan.css')); ?>">
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="/" class="brand">
                <div class="brand__icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <span class="brand__name">SIPB</span>
                    <span class="brand__tagline">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="/">Beranda</a>
                <a href="/#pengumuman">Pengumuman</a>
                <a href="/#laporan-terkini">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">

                <?php if(Auth::guard('masyarakat')->check()): ?>
                    <!-- Aktif jika Masyarakat berhasil Login -->
                    <div class="dropdown">
                        <!-- Mengganti Login menjadi button dengan Username pengguna  -->
                        <button class="btn btn--outline btn--sm dropdown-toggle" onclick="toggleDropdown(event)">
                            <i class="fa-solid fa-user"></i> <?php echo e(Auth::guard('masyarakat')->user()->nama_masyarakat ?? Auth::guard('masyarakat')->user()->username); ?> <i class="fa-solid fa-chevron-down" style="margin-left: 0.25rem;"></i>
                        </button>
                        <div class="dropdown-menu" id="accountDropdown">
                            <a href="#" class="dropdown-item">
                                <i class="fa-solid fa-user"></i> Profil
                            </a>
                            <a href="<?php echo e(route('laporan.saya')); ?>" class="dropdown-item laporan-saya">
                                <i>Laporan Saya</i>
                            </a>
                            <a href="<?php echo e(route('notifikasi.index')); ?>" class="dropdown-item notifikasi">
                                <i>Notifikasi</i>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn--outline btn--sm">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Notifikasi berhasil (muncul setelah submit / redirect sukses) -->
    <p class="laporan-berhasil <?php echo e(session('success') ? 'is-visible' : ''); ?>">
        <i class="fa-solid fa-circle-check"></i> Laporan sedang di proses
    </p>

    <?php if($errors->any()): ?>
        <div id="laporan-errors" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <?php if($errors->has('duplikat')): ?>
                <p class="laporan-duplikat" style="margin: 0; font-weight: bold;"><?php echo e($errors->first('duplikat')); ?></p>
            <?php else: ?>
                <ul style="margin: 0; padding-left: 1.5rem;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

        <div class="form-card">
            <div class="form-card__header">
                <h1 class="form-card__title"><i class="fa-solid fa-pen-to-square text-red-dark"></i> Buat Laporan Darurat</h1>
                <p class="form-card__subtitle">Laporkan kejadian bencana atau darurat secara akurat. Tanpa wajib akun.</p>
            </div>

            <form id="form-laporan" action="<?php echo e(route('laporan.submit')); ?>" method="POST" enctype="multipart/form-data">
              
                <?php echo csrf_field(); ?>

                <!-- Identitas Pelapor -->
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap Pelapor</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda..." value="<?php echo e(Auth::guard('masyarakat')->user()->nama_masyarakat ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nik">Nomor Induk Kependudukan (NIK)</label>
                    <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda..." maxlength="16" value="<?php echo e(Auth::guard('masyarakat')->user()->nik ?? ''); ?>" required>
                    <span id="nik-error" class="error-text"></span>
                </div>

                <!-- Kategori Bencana -->
                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori / Kelompok Bencana</label>
                    <select id="kategori_id" name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori Bencana --</option>
                        <?php $__currentLoopData = $kategoriBencana; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kategori->id_kategori); ?>" <?php echo e(old('kategori_id') == $kategori->id_kategori ? 'selected' : ''); ?>>
                                <?php echo e($kategori->nama_kategori); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Pilih kategori/kelompok terlebih dahulu untuk menampilkan jenis bencana.</p>
                </div>

                <!-- Jenis Bencana (difilter berdasarkan kategori) -->
                <div class="form-group">
                    <label class="form-label" for="jenis_bencana">Jenis Bencana / Kejadian</label>
                    <select id="jenis_bencana" name="jenis_bencana" class="form-control" required disabled>
                        <option value="">-- Pilih Kategori Bencana terlebih dahulu --</option>
                    </select>
                </div>

                <!-- Form Dinamis MBG (Sekolah) -->
                <div id="mbg-school-group" class="form-group hidden">
                    <label class="form-label" for="sekolah">Sekolah Terkait (Kasus MBG)</label>
                    <select id="sekolah" name="sekolah_id" class="form-control">
                        <option value="">-- Pilih Sekolah --</option>
                        <?php $__currentLoopData = $sekolahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sekolah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sekolah->id_sekolah); ?>"><?php echo e($sekolah->nama_sekolah); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Wilayah Administratif -->
                <div class="form-group">
                    <label class="form-label" for="provinsi_id">Provinsi</label>
                    <select id="provinsi_id" name="provinsi_id" class="form-control" required>
                        <option value="">-- Pilih Provinsi --</option>
                        <?php $__currentLoopData = $provinsis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provinsi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($provinsi->id_provinsi); ?>" <?php echo e(old('provinsi_id') == $provinsi->id_provinsi ? 'selected' : ''); ?>>
                                <?php echo e($provinsi->nama_provinsi); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kabupaten_kota_id">Kabupaten / Kota</label>
                    <select id="kabupaten_kota_id" name="kabupaten_kota_id" class="form-control" required>
                        <option value="">-- Pilih Provinsi terlebih dahulu --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-control" required>
                        <option value="">-- Pilih Kabupaten/Kota terlebih dahulu --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="desa_id">Desa / Kelurahan</label>
                    <select id="desa_id" name="desa_id" class="form-control" required>
                        <option value="">-- Pilih Kecamatan terlebih dahulu --</option>
                    </select>
                </div>

                <!-- Alamat detail -->
                <div class="form-group">
                    <label class="form-label" for="wilayah">Alamat Detail Kejadian</label>
                    <input type="text" id="wilayah" name="wilayah" class="form-control" placeholder="Contoh: Kp. Cikopo RT 02/RW 05, dekat jembatan" value="<?php echo e(old('wilayah')); ?>" required>
                </div>

                <!-- Waktu Kejadian -->
                <div class="form-group">
                    <label class="form-label" for="waktu_kejadian">Waktu Kejadian</label>
                    <input type="datetime-local" id="waktu_kejadian" name="waktu_kejadian" class="form-control" max="<?php echo e(now()->format('Y-m-d\TH:i')); ?>" required>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Waktu kejadian tidak boleh melebihi waktu saat ini.</p>
                    <span id="waktu-kejadian-error" class="error-text"></span>
                    <input type="hidden" id="timezone_offset" name="timezone_offset" value="">
                </div>

                <!-- Deskripsi Laporan -->
                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi &amp; Kronologi Kejadian</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Jelaskan secara ringkas situasi terkini dan kebutuhan darurat di lokasi..." required></textarea>
                </div>

                <!-- Unggah Foto Bukti -->
                <div class="form-group">
                    <label class="form-label" for="foto_bukti">Unggah Foto Bukti Kejadian</label>
                    <input type="file" id="foto_bukti" name="foto_bukti" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" required>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Format didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal: 10 MB.</p>
                    <span id="foto-error" class="error-text"></span>
                </div>

                <!-- Tombol Submit -->
                <div style="margin-top: 2rem;">
                    <button type="submit" class="btn btn--danger btn--lg">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Laporan Darurat
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        // Data kategori & jenis bencana untuk dropdown bertingkat.
        window.kategoriBencanaData = <?php echo json_encode($kategoriBencanaData, 15, 512) ?>;
        window.oldKategoriId = <?php echo json_encode(old('kategori_id'), 15, 512) ?>;
        window.oldJenisBencana = <?php echo json_encode(old('jenis_bencana'), 15, 512) ?>;

        // URL endpoint dropdown wilayah bertingkat.
        window.wilayahRoutes = {
            kabupaten: <?php echo json_encode(route('wilayah.kabupaten', ['provinsi' => '__ID__']), 512) ?>,
            kecamatan: <?php echo json_encode(route('wilayah.kecamatan', ['kabupaten' => '__ID__']), 512) ?>,
            desa: <?php echo json_encode(route('wilayah.desa', ['kecamatan' => '__ID__']), 512) ?>,
        };

        // Nilai lama agar pilihan wilayah tetap tersimpan saat validasi gagal.
        window.wilayahOld = {
            kabupaten: <?php echo json_encode(old('kabupaten_kota_id'), 15, 512) ?>,
            kecamatan: <?php echo json_encode(old('kecamatan_id'), 15, 512) ?>,
            desa: <?php echo json_encode(old('desa_id'), 15, 512) ?>,
        };
    </script>
    <!-- Script JS -->
    <script src="<?php echo e(asset('assets/js/masyarakat/buat-laporan.js')); ?>"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\admin_gabunganMasyarakat\Sistem-Informasi-Pelaporan-Bencana\resources\views/masyarakat/laporan/buat-laporan.blade.php ENDPATH**/ ?>