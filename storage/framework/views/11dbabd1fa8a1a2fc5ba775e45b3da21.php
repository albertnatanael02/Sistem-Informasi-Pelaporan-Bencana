
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Penanganan Laporan - SIPB</title>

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
            <h2>Status Penanganan Laporan</h2>
            <p>
                Pantau dan perbarui proses penanganan laporan bencana.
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

        <!-- Tabel Penanganan -->
        <section class="table-box">

            <h3>Daftar Laporan Penanganan</h3>

            <div class="table-scroll">

                <table>
                    <thead>
                        <tr>
                            <th>Kode Laporan</th>
                            <th>Judul Laporan</th>
                            <th>Lokasi</th>
                            <th>Keparahan</th>
                            <th>Status Penanganan</th>
                            <th>Perbarui Penanganan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($item->kode_unik); ?></td>

                                <td><?php echo e($item->judul_laporan); ?></td>

                                <td><?php echo e($item->alamat_lokasi); ?></td>

                                <td><?php echo e($item->tingkat_keparahan); ?></td>

                                <td>
                                    <span class="status">
                                        <?php echo e($item->status_penanganan); ?>

                                    </span>
                                </td>

                                <td>
                                    <?php if($item->status_penanganan !== 'Selesai'): ?>

                                        <form
                                            method="POST"
                                            action="<?php echo e(route('petugas.penanganan.update', $item->id_laporan)); ?>"
                                            class="update-form"
                                        >
                                            <?php echo csrf_field(); ?>

                                            <select name="status_penanganan" required>
                                                <?php if($item->status_penanganan === 'Belum Ditangani'): ?>
                                                    <option value="Sedang Ditangani">
                                                        Sedang Ditangani
                                                    </option>
                                                <?php elseif($item->status_penanganan === 'Sedang Ditangani'): ?>
                                                    <option value="Selesai">
                                                        Selesai
                                                    </option>
                                                <?php endif; ?>
                                            </select>

                                            <textarea
                                                name="keterangan"
                                                placeholder="Catatan tindakan penanganan..."
                                                rows="3"
                                                required
                                            ></textarea>

                                            <button type="submit" class="save-button">
                                                Perbarui Status
                                            </button>
                                        </form>

                                    <?php else: ?>

                                        <span class="finished">
                                            Penanganan selesai
                                        </span>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada laporan yang perlu ditangani.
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
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/penanganan/penanganan.blade.php ENDPATH**/ ?>