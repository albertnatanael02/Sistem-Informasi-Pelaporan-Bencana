
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Darurat - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-8">

    <a href="<?php echo e(route('petugas.dashboard')); ?>"
       class="text-blue-600 hover:underline">
        ← Kembali ke Dashboard
    </a>

    <h1 class="text-2xl font-bold mt-5">
        Pengumuman Darurat
    </h1>

    <p class="text-gray-600 mt-1">
        Buat dan kelola pengumuman informasi bencana di wilayah tugas Anda.
    </p>

    <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mt-5">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mt-5">
            <ul class="list-disc ml-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Pengumuman -->
    <div class="bg-white rounded-lg shadow p-6 mt-6">

        <h2 class="text-lg font-semibold mb-4">
            Buat Pengumuman Baru
        </h2>

        <form action="<?php echo e(route('petugas.pengumuman.store')); ?>"
              method="POST">

            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Judul Pengumuman
                </label>

                <input type="text"
                       name="judul_pengumuman"
                       value="<?php echo e(old('judul_pengumuman')); ?>"
                       required
                       maxlength="255"
                       class="w-full border rounded-lg p-3"
                       placeholder="Contoh: Peringatan Banjir Desa Andir">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Isi Pengumuman
                </label>

                <textarea name="isi_pengumuman"
                          rows="5"
                          required
                          class="w-full border rounded-lg p-3"
                          placeholder="Tuliskan informasi atau imbauan kepada masyarakat..."><?php echo e(old('isi_pengumuman')); ?></textarea>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Hubungkan dengan Laporan (Opsional)
                </label>

                <select name="id_laporan"
                        class="w-full border rounded-lg p-3">

                    <option value="">Tanpa laporan terkait</option>

                    <?php $__currentLoopData = $daftarLaporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($laporan->id_laporan); ?>"
                            <?php echo e(old('id_laporan') == $laporan->id_laporan ? 'selected' : ''); ?>>
                            <?php echo e($laporan->kode_unik); ?> - <?php echo e($laporan->judul_laporan); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <p class="text-sm text-gray-500 mt-1">
                    Hubungan laporan dapat dipilih jika tersedia.
                </p>
            </div>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                Terbitkan Pengumuman
            </button>

        </form>
    </div>

    <!-- Riwayat Pengumuman -->
    <div class="bg-white rounded-lg shadow p-6 mt-7">

        <h2 class="text-lg font-semibold mb-4">
            Riwayat Pengumuman
        </h2>

        <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="border rounded-lg p-4 mb-4">

                <div class="flex justify-between items-start gap-4">

                    <div>
                        <h3 class="font-semibold text-lg">
                            <?php echo e($item->judul_pengumuman); ?>

                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            <?php echo e($item->tanggal_terbit); ?>

                            ·
                            <?php echo e($item->waktu_terbit); ?>

                        </p>
                    </div>

                    <?php if($item->status_aktif): ?>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            Aktif
                        </span>
                    <?php else: ?>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">
                            Nonaktif
                        </span>
                    <?php endif; ?>

                </div>

                <p class="text-gray-700 mt-4 whitespace-pre-line">
                    <?php echo e($item->isi_pengumuman); ?>

                </p>

                <?php if($item->kode_unik): ?>
                    <p class="text-sm text-gray-500 mt-3">
                        Laporan terkait: <?php echo e($item->kode_unik); ?>

                    </p>
                <?php endif; ?>

                <form action="<?php echo e(route('petugas.pengumuman.toggle', $item->id_pengumuman)); ?>"
                      method="POST"
                      class="mt-4">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg text-white
                            <?php echo e($item->status_aktif ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700'); ?>">

                        <?php echo e($item->status_aktif ? 'Nonaktifkan' : 'Aktifkan Kembali'); ?>


                    </button>

                </form>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <p class="text-gray-500">
                Belum ada pengumuman di wilayah tugas Anda.
            </p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
<?php /**PATH C:\Users\alber\OneDrive\Dokumen\Kuliah\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/petugas/pengumuman/pengumuman.blade.php ENDPATH**/ ?>