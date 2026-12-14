
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koordinasi Eksternal - SIPB</title>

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
            <h2>Koordinasi Eksternal</h2>

            <p>
                Catat koordinasi dengan instansi terkait dalam penanganan bencana.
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

        <!-- Form Tambah Koordinasi -->
        <section class="form-box">

            <h3>Tambah Koordinasi</h3>

            <?php if($laporan->isEmpty()): ?>

                <div class="message warning">
                    Belum ada penanganan aktif yang dapat dikoordinasikan.
                </div>

            <?php else: ?>

                <form action="<?php echo e(route('petugas.koordinasi.store')); ?>"
                      method="POST"
                      class="coord-form">

                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>Laporan yang Ditangani</label>

                        <select name="id_penanganan" required>
                            <option value="">-- Pilih Laporan --</option>

                            <?php $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id_penanganan); ?>"
                                    <?php echo e(old('id_penanganan') == $item->id_penanganan ? 'selected' : ''); ?>>
                                    <?php echo e($item->kode_unik); ?> - <?php echo e($item->judul_laporan); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Instansi</label>

                        <input type="text"
                               name="nama_instansi"
                               value="<?php echo e(old('nama_instansi')); ?>"
                               placeholder="Contoh: BPBD Kabupaten Bandung"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Peran Bantuan</label>

                        <textarea name="peran_bantuan"
                                  rows="3"
                                  required
                                  placeholder="Jelaskan bantuan atau peran instansi..."><?php echo e(old('peran_bantuan')); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Koordinasi</label>

                        <input type="date"
                               name="tanggal_koordinasi"
                               value="<?php echo e(old('tanggal_koordinasi', date('Y-m-d'))); ?>"
                               required>
                    </div>

                    <button type="submit" class="save-button">
                        Simpan Koordinasi
                    </button>

                </form>

            <?php endif; ?>

        </section>

        <!-- Riwayat Koordinasi -->
        <section class="table-box">

            <h3>Riwayat Koordinasi</h3>

            <div class="table-scroll">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Laporan</th>
                            <th>Instansi</th>
                            <th>Peran Bantuan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $koordinasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>

                                <td><?php echo e($item->kode_unik); ?></td>

                                <td><?php echo e($item->nama_instansi); ?></td>

                                <td><?php echo e($item->peran_bantuan); ?></td>

                                <td>
                                    <?php echo e(\Carbon\Carbon::parse($item->tanggal_koordinasi)->format('d-m-Y')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada riwayat koordinasi.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/koordinasi/koordinasi.blade.php ENDPATH**/ ?>