
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koordinasi Eksternal - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-6 py-8">

        <div class="mb-6">
            <a href="<?php echo e(route('petugas.dashboard')); ?>"
               class="text-blue-600 hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-4">
                Koordinasi Eksternal
            </h1>

            <p class="text-gray-500 mt-1">
                Catat koordinasi dengan instansi terkait dalam penanganan bencana.
            </p>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Form Tambah Koordinasi -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">

            <h2 class="text-lg font-semibold mb-5">
                Tambah Koordinasi
            </h2>

            <?php if($laporan->isEmpty()): ?>
                <div class="bg-yellow-50 text-yellow-700 p-4 rounded-lg">
                    Belum ada penanganan aktif yang dapat dikoordinasikan.
                </div>
            <?php else: ?>
                <form action="<?php echo e(route('petugas.koordinasi.store')); ?>"
                      method="POST"
                      class="space-y-4">

                    <?php echo csrf_field(); ?>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Laporan yang Ditangani
                        </label>

                        <select name="id_penanganan"
                                required
                                class="w-full border rounded-lg px-4 py-2">

                            <option value="">-- Pilih Laporan --</option>

                            <?php $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id_penanganan); ?>"
                                    <?php echo e(old('id_penanganan') == $item->id_penanganan ? 'selected' : ''); ?>>
                                    <?php echo e($item->kode_unik); ?> - <?php echo e($item->judul_laporan); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Nama Instansi
                        </label>

                        <input type="text"
                               name="nama_instansi"
                               value="<?php echo e(old('nama_instansi')); ?>"
                               placeholder="Contoh: BPBD Kabupaten Bandung"
                               required
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Peran Bantuan
                        </label>

                        <textarea name="peran_bantuan"
                                  rows="3"
                                  required
                                  placeholder="Jelaskan bantuan atau peran instansi..."
                                  class="w-full border rounded-lg px-4 py-2"><?php echo e(old('peran_bantuan')); ?></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Tanggal Koordinasi
                        </label>

                        <input type="date"
                               name="tanggal_koordinasi"
                               value="<?php echo e(old('tanggal_koordinasi', date('Y-m-d'))); ?>"
                               required
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Simpan Koordinasi
                    </button>

                </form>
            <?php endif; ?>
        </div>

        <!-- Riwayat Koordinasi -->
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-lg font-semibold mb-5">
                Riwayat Koordinasi
            </h2>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Kode Laporan</th>
                            <th class="p-3">Instansi</th>
                            <th class="p-3">Peran Bantuan</th>
                            <th class="p-3">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        <?php $__empty_1 = true; $__currentLoopData = $koordinasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="p-3"><?php echo e($index + 1); ?></td>

                                <td class="p-3 font-medium">
                                    <?php echo e($item->kode_unik); ?>

                                </td>

                                <td class="p-3">
                                    <?php echo e($item->nama_instansi); ?>

                                </td>

                                <td class="p-3">
                                    <?php echo e($item->peran_bantuan); ?>

                                </td>

                                <td class="p-3">
                                    <?php echo e(\Carbon\Carbon::parse($item->tanggal_koordinasi)->format('d-m-Y')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5"
                                    class="p-6 text-center text-gray-500">
                                    Belum ada riwayat koordinasi.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/petugas/koordinasi/koordinasi.blade.php ENDPATH**/ ?>