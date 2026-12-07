(function () {
    'use strict';

    const form = document.getElementById('form-laporan');
    const jenisBencanaSelect = document.getElementById('jenis_bencana');
    const mbgGroup = document.getElementById('mbg-school-group');
    const fotoInput = document.getElementById('foto_bukti');

    // Toggle Form Dinamis MBG
    function handleJenisBencanaChange() {
        const selectedVal = jenisBencanaSelect.value;
        if (selectedVal === 'keracunan-mbg') {
            mbgGroup.classList.remove('hidden');
            document.getElementById('sekolah').setAttribute('required', 'true');
        } else {
            mbgGroup.classList.add('hidden');
            document.getElementById('sekolah').removeAttribute('required');
        }
    }

    jenisBencanaSelect.addEventListener('change', handleJenisBencanaChange);
    handleJenisBencanaChange(); // Inisialisasi awal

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

        // Validasi Foto Bukti (Maks 5 MB, tipe gambar)
        if (fotoInput.files.length > 0) {
            const file = fotoInput.files[0];
            const fileSizeMB = file.size / (1024 * 1024);
            const fotoError = document.getElementById('foto-error');

            if (fileSizeMB > 5) {
                fotoInput.parentElement.classList.add('error');
                fotoError.textContent = 'Ukuran file foto maksimal 5 MB.';
                isValid = false;
            } else if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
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
            // Simulasi sukses kirim jika belum ada backend
            // e.preventDefault();
            // alert('Laporan berhasil dikirim!');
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