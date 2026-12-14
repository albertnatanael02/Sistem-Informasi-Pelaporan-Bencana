
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Darurat - SIPB</title>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/petugas.css')); ?>">
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <?php echo $__env->make('petugas.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Konten Utama -->
    <main class="content">

        <!-- Header -->
        <header class="header">
            <h2>Pengumuman Darurat</h2>

            <p>
                Buat dan kelola pengumuman informasi bencana di wilayah tugas Anda.
            </p>
        </header>

        <!-- Pesan Berhasil -->
        <?php if(session('success')): ?>
            <div class="message success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Pesan Error -->
        <?php if($errors->any()): ?>
            <div class="message error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form Pengumuman -->
        <section class="form-box">

            <h3>Buat Pengumuman Baru</h3>

            <form action="<?php echo e(route('petugas.pengumuman.store')); ?>"
                  method="POST"
                  class="announcement-form">

                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label>Judul Pengumuman</label>

                    <input type="text"
                           name="judul_pengumuman"
                           value="<?php echo e(old('judul_pengumuman')); ?>"
                           required
                           maxlength="255"
                           placeholder="Contoh: Peringatan Banjir Desa Andir">
                </div>

                <div class="form-group">
                    <label>Isi Pengumuman</label>

                    <textarea name="isi_pengumuman"
                              rows="5"
                              required
                              placeholder="Tuliskan informasi atau imbauan kepada masyarakat..."><?php echo e(old('isi_pengumuman')); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Hubungkan dengan Laporan (Opsional)</label>

                    <select name="id_laporan">
                        <option value="">Tanpa laporan terkait</option>

                        <?php $__currentLoopData = $daftarLaporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($laporan->id_laporan); ?>"
                                <?php echo e(old('id_laporan') == $laporan->id_laporan ? 'selected' : ''); ?>>
                                <?php echo e($laporan->kode_unik); ?> - <?php echo e($laporan->judul_laporan); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <p class="form-note">
                        Hubungan laporan dapat dipilih jika tersedia.
                    </p>
                </div>

                <button type="submit" class="save-button">
                    Terbitkan Pengumuman
                </button>

            </form>

        </section>

        <!-- Riwayat Pengumuman -->
        <section class="announcement-list">

            <h3>Riwayat Pengumuman</h3>

            <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <article class="announcement-card">

                    <div class="announcement-head">

                        <div>
                            <h4><?php echo e($item->judul_pengumuman); ?></h4>

                            <p class="announcement-date">
                                <?php echo e($item->tanggal_terbit); ?>

                                ·
                                <?php echo e($item->waktu_terbit); ?>

                            </p>
                        </div>

                        <?php if($item->status_aktif): ?>
                            <span class="announcement-status active-status">
                                Aktif
                            </span>
                        <?php else: ?>
                            <span class="announcement-status inactive-status">
                                Nonaktif
                            </span>
                        <?php endif; ?>

                    </div>

                    <p class="announcement-content"><?php echo e($item->isi_pengumuman); ?></p>

                    <?php if($item->kode_unik): ?>
                        <p class="announcement-report">
                            Laporan terkait: <?php echo e($item->kode_unik); ?>

                        </p>
                    <?php endif; ?>

                    <form action="<?php echo e(route('petugas.pengumuman.toggle', $item->id_pengumuman)); ?>"
                          method="POST"
                          class="toggle-form">

                        <?php echo csrf_field(); ?>

                        <?php if($item->status_aktif): ?>
                            <button type="submit" class="deactivate-button">
                                Nonaktifkan
                            </button>
                        <?php else: ?>
                            <button type="submit" class="activate-button">
                                Aktifkan Kembali
                            </button>
                        <?php endif; ?>

                    </form>

                </article>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <p class="empty">
                    Belum ada pengumuman di wilayah tugas Anda.
                </p>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/pengumuman/pengumuman.blade.php ENDPATH**/ ?>