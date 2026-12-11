(function () {
    'use strict';

    const form = document.getElementById('form-laporan');
    const fotoInput = document.getElementById('foto_bukti');
    const fotoGroup = document.getElementById('foto-group');
    const fotoError = document.getElementById('foto-error');
    const fotoPreviewWrap = document.getElementById('foto-preview-wrap');
    const fotoPreview = document.getElementById('foto-preview');

    const MAX_FOTO_MB = 10;
    const FORMAT_FOTO = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

    let previewUrl = null;

    /* ---------- Pratinjau Foto Baru ---------- */
    function sembunyikanPratinjau() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
        if (fotoPreview) {
            fotoPreview.removeAttribute('src');
        }
        if (fotoPreviewWrap) {
            fotoPreviewWrap.classList.add('hidden');
        }
    }

    function tampilkanErrorFoto(pesan) {
        if (fotoGroup) fotoGroup.classList.add('error');
        if (fotoError) fotoError.textContent = pesan;
        sembunyikanPratinjau();
    }

    function bersihkanErrorFoto() {
        if (fotoGroup) fotoGroup.classList.remove('error');
        if (fotoError) fotoError.textContent = '';
    }

    function validasiFoto(file) {
        if (!file) {
            bersihkanErrorFoto();
            sembunyikanPratinjau();
            return true;
        }

        if (!FORMAT_FOTO.includes(file.type)) {
            tampilkanErrorFoto('Format file harus JPG, JPEG, PNG, atau WEBP.');
            return false;
        }

        if (file.size > MAX_FOTO_MB * 1024 * 1024) {
            tampilkanErrorFoto('Ukuran file foto maksimal ' + MAX_FOTO_MB + ' MB.');
            return false;
        }

        bersihkanErrorFoto();
        return true;
    }

    if (fotoInput) {
        fotoInput.addEventListener('change', function () {
            const file = this.files && this.files[0] ? this.files[0] : null;

            if (!validasiFoto(file) || !file) {
                return;
            }

            sembunyikanPratinjau();
            previewUrl = URL.createObjectURL(file);

            if (fotoPreview && fotoPreviewWrap) {
                fotoPreview.src = previewUrl;
                fotoPreviewWrap.classList.remove('hidden');
            }
        });
    }

    /* ---------- Validasi & Status Saat Submit ---------- */
    if (form) {
        form.addEventListener('submit', function (e) {
            const file = fotoInput && fotoInput.files ? fotoInput.files[0] : null;

            if (!validasiFoto(file)) {
                e.preventDefault();
                if (fotoError) {
                    fotoError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            // Tampilkan status "menyimpan" sampai server selesai memproses.
            const notif = document.querySelector('.laporan-berhasil');
            if (notif) {
                notif.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan perubahan...';
                notif.classList.add('is-visible', 'is-loading');
                notif.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
            }
        });
    }

    // Jika ada error validasi dari server, gulir otomatis ke kotak error.
    const errorBox = document.getElementById('laporan-errors');
    if (errorBox) {
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
})();

window.toggleDropdown = function (event) {
    if (event) {
        event.stopPropagation();
    }
    const menu = document.getElementById('accountDropdown');
    if (menu) {
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
};

window.addEventListener('click', function (event) {
    const menu = document.getElementById('accountDropdown');
    const toggle = document.querySelector('.dropdown-toggle');
    if (menu && menu.style.display === 'block') {
        if (toggle && !toggle.contains(event.target) && !menu.contains(event.target)) {
            menu.style.display = 'none';
        }
    }
});
