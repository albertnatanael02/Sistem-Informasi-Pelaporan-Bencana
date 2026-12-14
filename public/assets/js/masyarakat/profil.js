(function () {
    'use strict';

    const form = document.getElementById('form-profil');
    const nikInput = document.getElementById('nik');
    const hpInput = document.getElementById('no_hp');
    const passwordInput = document.getElementById('password');

    if (!form) return;

    form.addEventListener('submit', function (e) {
        let isValid = true;

        // Validasi NIK (harus tepat 16 digit angka)
        const nikVal = nikInput.value.trim();
        const nikRegex = /^\d{16}$/;

        if (!nikRegex.test(nikVal)) {
            nikInput.classList.add('error');
            isValid = false;
            // Tampilkan error message jika belum ada
            let nikError = nikInput.parentElement.querySelector('.error-text');
            if (!nikError) {
                nikError = document.createElement('span');
                nikError.className = 'error-text';
                nikInput.parentElement.appendChild(nikError);
            }
            nikError.textContent = 'NIK harus berupa 16 digit angka yang valid.';
        } else {
            nikInput.classList.remove('error');
            const nikError = nikInput.parentElement.querySelector('.error-text');
            if (nikError) nikError.textContent = '';
        }

        // Validasi No HP (opsional, tapi jika diisi harus angka dan minimal 10 digit)
        if (hpInput.value.trim()) {
            const hpVal = hpInput.value.trim();
            const hpRegex = /^\d{10,15}$/;
            if (!hpRegex.test(hpVal)) {
                hpInput.classList.add('error');
                isValid = false;
                let hpError = hpInput.parentElement.querySelector('.error-text');
                if (!hpError) {
                    hpError = document.createElement('span');
                    hpError.className = 'error-text';
                    hpInput.parentElement.appendChild(hpError);
                }
                hpError.textContent = 'Nomor HP tidak valid (10-15 digit angka).';
            } else {
                hpInput.classList.remove('error');
                const hpError = hpInput.parentElement.querySelector('.error-text');
                if (hpError) hpError.textContent = '';
            }
        }

        // Validasi Kata Sandi Baru (opsional, minimal 8 karakter)
        if (passwordInput.value.trim()) {
            const passwordVal = passwordInput.value;
            if (passwordVal.length < 8) {
                passwordInput.classList.add('error');
                isValid = false;
                let passwordError = passwordInput.parentElement.querySelector('.error-text');
                if (!passwordError) {
                    passwordError = document.createElement('span');
                    passwordError.className = 'error-text';
                    passwordInput.parentElement.appendChild(passwordError);
                }
                passwordError.textContent = 'Kata sandi minimal 8 karakter.';
            } else {
                passwordInput.classList.remove('error');
                const passwordError = passwordInput.parentElement.querySelector('.error-text');
                if (passwordError) passwordError.textContent = '';
            }
        }

        if (!isValid) {
            e.preventDefault();
            // Scroll ke error pertama
            const firstError = form.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            // Loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
            }
        }
    });

    // Dropdown toggle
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
})();