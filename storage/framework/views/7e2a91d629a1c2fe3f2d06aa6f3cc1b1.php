
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/register.css')); ?>">
</head>
<body>
    <div class="register-container">
        <h1>Registrasi Masyarakat</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.process')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="<?php echo e(old('nik')); ?>"
                maxlength="16"
                required
                placeholder="Nomor Induk Kehurangan"
            >
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_masyarakat"
                value="<?php echo e(old('nama_masyarakat')); ?>"
                required
                placeholder="Nama lengkap Anda"
            >
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                value="<?php echo e(old('no_hp')); ?>"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="20"
                autocomplete="tel"
                placeholder="Contoh: 081234567890"
            >
            <small class="field-hint">Nomor HP hanya boleh berisi angka.</small>
        </div>

        <h2 class="section-title">Domisili</h2>

        <div class="form-group">
            <label for="provinsi_id">Provinsi</label>
            <select id="provinsi_id" name="provinsi_id" required>
                <option value="">-- Pilih Provinsi --</option>
                <?php $__currentLoopData = $provinsis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provinsi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($provinsi->id_provinsi); ?>" <?php echo e((string) old('provinsi_id') === (string) $provinsi->id_provinsi ? 'selected' : ''); ?>>
                        <?php echo e($provinsi->nama_provinsi); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="kabupaten_kota_id">Kabupaten / Kota</label>
            <select id="kabupaten_kota_id" name="kabupaten_kota_id" required disabled>
                <option value="">-- Pilih Kabupaten/Kota --</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kecamatan_id">Kecamatan</label>
            <select id="kecamatan_id" name="kecamatan_id" required disabled>
                <option value="">-- Pilih Kecamatan --</option>
            </select>
        </div>

        <div class="form-group">
            <label for="id_desa">Desa / Kelurahan</label>
            <select id="id_desa" name="id_desa" required disabled>
                <option value="">-- Pilih Desa/Kelurahan --</option>
            </select>
            <small class="field-hint">Desa ini digunakan untuk menerima pengumuman/peringatan sesuai domisili Anda.</small>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?php echo e(old('username')); ?>"
                required
                placeholder="Buat username"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                minlength="8"
                required
                placeholder="Buat password (minimal 8 karakter)"
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                minlength="8"
                required
                placeholder="Ulangi password"
            >
        </div>

        <button type="submit" class="btn-register">Daftar</button>
    </form>

    <p class="login-link">
        Sudah memiliki akun?
        <a href="<?php echo e(route('login')); ?>">Login</a>
    </p>
    </div>

    <script>
        // Nomor HP hanya menerima angka. Berlaku untuk mengetik, menempel,
        // dan drag-and-drop, termasuk membersihkan nilai lama saat halaman dimuat.
        (function () {
            const noHpInput = document.getElementById('no_hp');
            if (!noHpInput) return;

            const keepDigitsOnly = function () {
                const digitsOnly = noHpInput.value.replace(/\D+/g, '');
                if (noHpInput.value !== digitsOnly) {
                    noHpInput.value = digitsOnly;
                }
            };

            keepDigitsOnly();
            noHpInput.addEventListener('input', keepDigitsOnly);
            noHpInput.addEventListener('paste', function () {
                // Tunggu hingga teks hasil tempel masuk ke input.
                setTimeout(keepDigitsOnly, 0);
            });
        })();
    </script>
    <script>
        window.wilayahSelectConfig = {
            provinsi: 'provinsi_id',
            kabupaten: 'kabupaten_kota_id',
            kecamatan: 'kecamatan_id',
            desa: 'id_desa',
            kabupatenUrl: <?php echo json_encode(route('wilayah.kabupaten', ['provinsi' => '__ID__']), 512) ?>,
            kecamatanUrl: <?php echo json_encode(route('wilayah.kecamatan', ['kabupaten' => '__ID__']), 512) ?>,
            desaUrl: <?php echo json_encode(route('wilayah.desa', ['kecamatan' => '__ID__']), 512) ?>,
            selected: {
                kabupaten: <?php echo json_encode((string) old('kabupaten_kota_id', ''), 512) ?>,
                kecamatan: <?php echo json_encode((string) old('kecamatan_id', ''), 512) ?>,
                desa: <?php echo json_encode((string) old('id_desa', ''), 512) ?>,
            }
        };
    </script>
    <script src="<?php echo e(asset('assets/js/wilayah-select.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\admin_gabunganMasyarakat\Sistem-Informasi-Pelaporan-Bencana\resources\views/auth/register.blade.php ENDPATH**/ ?>