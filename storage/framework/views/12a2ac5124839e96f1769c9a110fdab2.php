
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 p-8">

    <div class="max-w-4xl mx-auto">

        <a href="<?php echo e(route('petugas.verifikasi')); ?>"
           class="text-blue-600 hover:underline">
            ← Kembali ke Verifikasi
        </a>

        <div class="bg-white rounded-xl shadow p-6 mt-5">

            <h1 class="text-2xl font-bold mb-6">
                Detail Laporan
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

            <div class="space-y-4">

                <div>
                    <p class="text-slate-500 text-sm">Kode Laporan</p>
                    <p class="font-semibold"><?php echo e($laporan->kode_unik); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Judul Laporan</p>
                    <p class="font-semibold"><?php echo e($laporan->judul_laporan); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Deskripsi</p>
                    <p><?php echo e($laporan->deskripsi); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Alamat Lokasi</p>
                    <p><?php echo e($laporan->alamat_lokasi); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Tanggal Kejadian</p>
                    <p><?php echo e($laporan->tanggal_kejadian); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Waktu Kejadian</p>
                    <p><?php echo e($laporan->waktu_kejadian); ?></p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Status Verifikasi</p>
                    <p class="font-semibold">
                        <?php echo e($laporan->status_verifikasi); ?>

                    </p>
                </div>

            </div>

            <?php if($laporan->status_verifikasi === 'Menunggu Verifikasi'): ?>

                <hr class="my-6">

                <h2 class="text-lg font-bold mb-4">
                    Tindakan Verifikasi
                </h2>

                <!-- Form untuk menyetujui laporan -->
                <form action="<?php echo e(route('petugas.verifikasi.setujui', $laporan->id_laporan)); ?>"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyetujui laporan ini?')">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700">
                        Setujui Laporan
                    </button>

                </form>

                <!-- Form untuk menolak laporan -->
                <form action="<?php echo e(route('petugas.verifikasi.tolak', $laporan->id_laporan)); ?>"
                      method="POST"
                      class="mt-6">

                    <?php echo csrf_field(); ?>

                    <label class="block font-semibold mb-2">
                        Alasan Penolakan
                    </label>

                    <textarea name="alasan_penolakan"
                              rows="4"
                              required
                              class="w-full border rounded-lg p-3"
                              placeholder="Tuliskan alasan penolakan laporan..."><?php echo e(old('alasan_penolakan')); ?></textarea>

                    <?php $__errorArgs = ['alasan_penolakan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-600 text-sm mt-1">
                            <?php echo e($message); ?>

                        </p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menolak laporan ini?')"
                            class="bg-red-600 text-white px-5 py-3 rounded-lg hover:bg-red-700 mt-3">
                        Tolak Laporan
                    </button>

                </form>

            <?php else: ?>

                <div class="mt-6 bg-slate-100 p-4 rounded-lg">
                    <p class="font-semibold text-slate-700">
                        Laporan ini sudah diproses.
                    </p>
                    <p class="text-sm text-slate-600">
                        Tindakan verifikasi tidak tersedia lagi.
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>
<?php /**PATH C:\Semester 5\RPL\Sistem-Informasi-Pelaporan-Bencana\resources\views/petugas/verifikasi/detail.blade.php ENDPATH**/ ?>