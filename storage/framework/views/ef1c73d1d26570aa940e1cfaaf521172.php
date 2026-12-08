
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Laporan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 p-8">

    <div class="max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Verifikasi Laporan
        </h1>

            <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <p class="text-slate-500 mb-6">
            Daftar laporan bencana yang menunggu verifikasi.
        </p>

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-200 text-slate-700">
                    <tr>
                        <th class="p-4">Kode Laporan</th>
                        <th class="p-4">Judul</th>
                        <th class="p-4">Tanggal Laporan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr class="border-b hover:bg-slate-50">

                            <td class="p-4">
                                <?php echo e($item->kode_unik); ?>

                            </td>

                            <td class="p-4">
                                <?php echo e($item->judul_laporan); ?>

                            </td>

                            <td class="p-4">
                                <?php echo e($item->tanggal_laporan); ?>

                            </td>

                            <td class="p-4">
                                <span class="bg-yellow-100 text-yellow-700
                                             px-3 py-1 rounded-full text-sm">
                                    <?php echo e($item->status_verifikasi); ?>

                                </span>
                            </td>
                            <td class="p-4">
                                <a href="<?php echo e(route('petugas.verifikasi.detail', $item->id_laporan)); ?>"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="5"
                                class="p-8 text-center text-slate-500">
                                Tidak ada laporan yang menunggu verifikasi.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/petugas/verifikasi/verifikasi.blade.php ENDPATH**/ ?>