(function () {
    'use strict';

    const form = document.getElementById('form-laporan');
    const jenisBencanaSelect = document.getElementById('jenis_bencana');
    const mbgGroup = document.getElementById('mbg-school-group');
    const fotoInput = document.getElementById('foto_bukti');

    /* ---------- Dropdown Wilayah Bertingkat ---------- */
    const provinsiSelect = document.getElementById('provinsi_id');
    const kabupatenSelect = document.getElementById('kabupaten_kota_id');
    const kecamatanSelect = document.getElementById('kecamatan_id');
    const desaSelect = document.getElementById('desa_id');
    const wilayahRoutes = window.wilayahRoutes || {};
    const wilayahOld = window.wilayahOld || {};

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
    }

    async function loadOptions(select, url, placeholder, restoreValue) {
        resetSelect(select, 'Memuat data...');

        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('HTTP ' + response.status);

            const data = await response.json();
            resetSelect(select, placeholder);
            data.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.nama;
                select.appendChild(option);
            });

            if (restoreValue) {
                select.value = restoreValue;
            }
        } catch (error) {
            resetSelect(select, 'Gagal memuat data');
        }
    }

    provinsiSelect.addEventListener('change', function () {
        resetSelect(kabupatenSelect, '-- Pilih Kabupaten/Kota --');
        resetSelect(kecamatanSelect, '-- Pilih Kabupaten/Kota terlebih dahulu --');
        resetSelect(desaSelect, '-- Pilih Kecamatan terlebih dahulu --');

        if (this.value) {
            loadOptions(
                kabupatenSelect,
                wilayahRoutes.kabupaten.replace('__ID__', this.value),
                '-- Pilih Kabupaten/Kota --'
            );
        }
    });

    kabupatenSelect.addEventListener('change', function () {
        resetSelect(kecamatanSelect, '-- Pilih Kecamatan --');
        resetSelect(desaSelect, '-- Pilih Kecamatan terlebih dahulu --');

        if (this.value) {
            loadOptions(
                kecamatanSelect,
                wilayahRoutes.kecamatan.replace('__ID__', this.value),
                '-- Pilih Kecamatan --'
            );
        }
    });

    kecamatanSelect.addEventListener('change', function () {
        resetSelect(desaSelect, '-- Pilih Desa/Kelurahan --');

        if (this.value) {
            loadOptions(
                desaSelect,
                wilayahRoutes.desa.replace('__ID__', this.value),
                '-- Pilih Desa/Kelurahan --'
            );
        }
    });

    // Pulihkan pilihan wilayah lama setelah validasi gagal.
    async function restoreWilayah() {
        if (!provinsiSelect.value) return;

        await loadOptions(
            kabupatenSelect,
            wilayahRoutes.kabupaten.replace('__ID__', provinsiSelect.value),
            '-- Pilih Kabupaten/Kota --',
            wilayahOld.kabupaten
        );

        if (!kabupatenSelect.value) return;

        await loadOptions(
            kecamatanSelect,
            wilayahRoutes.kecamatan.replace('__ID__', kabupatenSelect.value),
            '-- Pilih Kecamatan --',
            wilayahOld.kecamatan
        );

        if (!kecamatanSelect.value) return;

        await loadOptions(
            desaSelect,
            wilayahRoutes.desa.replace('__ID__', kecamatanSelect.value),
            '-- Pilih Desa/Kelurahan --',
            wilayahOld.desa
        );
    }

    restoreWilayah();

    // Toggle Form Dinamis MBG berdasarkan flag jika_mbg dari database
    function handleJenisBencanaChange() {
        const selected = jenisBencanaSelect.selectedOptions[0];
        const isMbg = selected && selected.dataset.mbg === '1';

        if (isMbg) {
            mbgGroup.classList.remove('hidden');
            document.getElementById('sekolah').setAttribute('required', 'true');
        } else {
            mbgGroup.classList.add('hidden');
            document.getElementById('sekolah').removeAttribute('required');
        }
    }

    jenisBencanaSelect.addEventListener('change', handleJenisBencanaChange);
    handleJenisBencanaChange(); // Inisialisasi awal

    // Jika ada error validasi dari server, gulir otomatis ke kotak error.
    const errorBox = document.getElementById('laporan-errors');
    if (errorBox) {
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Validasi saat submit form
    form.addEventListener('submit', function (e) {
        let isValid = true;

        // Validasi NIK (harus tepat 16 digit angka)
        const nikInput = document.getElementById('nik');
        const nikVal = nikInput.value.trim();
        const nikError = document.getElementById('nik-error');
        const nikRegex = /^\d{16}$/;

        if (!nikRegex.test(nikVal)) {
            nikInput.parentElement.classList.add('error');
            nikError.textContent = 'NIK harus berupa 16 digit angka yang valid.';
            isValid = false;
        } else {
            nikInput.parentElement.classList.remove('error');
            nikError.textContent = '';
        }

        // Validasi Foto Bukti (Maks 10 MB, tipe gambar)
        if (fotoInput.files.length > 0) {
            const file = fotoInput.files[0];
            const fileSizeMB = file.size / (1024 * 1024);
            const fotoError = document.getElementById('foto-error');

            if (fileSizeMB > 10) {
                fotoInput.parentElement.classList.add('error');
                fotoError.textContent = 'Ukuran file foto maksimal 10 MB.';
                isValid = false;
            } else if (!['image/jpeg', 'image/png', 'image/jpg', 'image/webp'].includes(file.type)) {
                fotoInput.parentElement.classList.add('error');
                fotoError.textContent = 'Format file harus berupa JPG, JPEG, atau PNG.';
                isValid = false;
            } else {
                fotoInput.parentElement.classList.remove('error');
                fotoError.textContent = '';
            }
        }

        if (!isValid) {
            e.preventDefault();
            alert('Mohon periksa kembali isian formulir Anda, terdapat kesalahan input.');
        } else {
            // Tampilkan status "mengirim"; notifikasi sukses hijau hanya muncul setelah server menyimpan.
            const notif = document.querySelector('.laporan-berhasil');
            if (notif) {
                notif.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim laporan...';
                notif.classList.add('is-visible', 'is-loading');
                notif.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
            }
        }
    });
})();

window.toggleDropdown = function(event) {
    if (event) {
        event.stopPropagation();
    }
    const menu = document.getElementById('accountDropdown');
    if (menu) {
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
};

window.addEventListener('click', function(event) {
    const menu = document.getElementById('accountDropdown');
    const toggle = document.querySelector('.dropdown-toggle');
    if (menu && menu.style.display === 'block') {
        if (toggle && !toggle.contains(event.target) && !menu.contains(event.target)) {
            menu.style.display = 'none';
        }
    }
});