<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Penanganan Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f6fa;
        }

        h1 {
            color: #222;
        }

        a {
            text-decoration: none;
            color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e5e7eb;
        }

        .kosong {
            text-align: center;
            padding: 25px;
        }
    </style>
</head>
<body>

    
    <h1>Status Penanganan Laporan</h1>

    <a href="<?php echo e(route('petugas.dashboard')); ?>">Kembali ke Dashboard</a>

    <?php if(session('success')): ?>
        <p style="color: green;">
            <?php echo e(session('success')); ?>

        </p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div style="color: red;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0">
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
                    <td><?php echo e($item->status_penanganan); ?></td>

                    <td>
                        <?php if($item->status_penanganan !== 'Selesai'): ?>
                            <form
                                method="POST"
                                action="<?php echo e(route('petugas.penanganan.update', $item->id_laporan)); ?>"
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

                                <br><br>

                                <textarea
                                    name="keterangan"
                                    placeholder="Catatan tindakan penanganan..."
                                    rows="3"
                                    required
                                ></textarea>

                                <br><br>

                                <button type="submit">
                                    Perbarui Status
                                </button>
                            </form>
                        <?php else: ?>
                            <span>Penanganan selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">
                        Belum ada laporan yang perlu ditangani.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/petugas/penanganan/penanganan.blade.php ENDPATH**/ ?>