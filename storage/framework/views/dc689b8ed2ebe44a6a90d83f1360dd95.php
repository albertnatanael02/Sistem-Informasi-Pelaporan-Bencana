
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan</title>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/petugas.css')); ?>">
</head>

<body>

    <div class="layout">

        <?php echo $__env->make('petugas.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="content">

            <div class="header">
                <div>
                    <h1>Verifikasi Laporan</h1>
                    <p>Daftar laporan bencana yang menunggu verifikasi.</p>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="message success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="message error">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="table-box">

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Laporan</th>
                                <th>Judul</th>
                                <th>Tanggal Laporan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <tr>
                                    <td>
                                        <?php echo e($item->kode_unik); ?>

                                    </td>

                                    <td>
                                        <?php echo e($item->judul_laporan); ?>

                                    </td>

                                    <td>
                                        <?php echo e($item->tanggal_laporan); ?>

                                    </td>

                                    <td>
                                        <span class="status waiting">
                                            <?php echo e($item->status_verifikasi); ?>

                                        </span>
                                    </td>

                                    <td>
                                        <a href="<?php echo e(route('petugas.verifikasi.detail', $item->id_laporan)); ?>"
                                           class="detail-button">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>
                                    <td colspan="5" class="empty">
                                        Tidak ada laporan yang menunggu verifikasi.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            </div>

        </main>

    </div>

</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana-Testing2\Sistem-Informasi-Pelaporan-Bencana-Testing2\resources\views/petugas/verifikasi/verifikasi.blade.php ENDPATH**/ ?>