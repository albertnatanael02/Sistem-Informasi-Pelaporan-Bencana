(function () {
    'use strict';

    // Konfigurasi dikirim dari Blade melalui window.wilayahSelectConfig.
    const config = window.wilayahSelectConfig;
    if (!config) return;

    const provinsiSelect = document.getElementById(config.provinsi || 'provinsi_id');
    const kabupatenSelect = document.getElementById(config.kabupaten || 'kabupaten_kota_id');
    const kecamatanSelect = document.getElementById(config.kecamatan || 'kecamatan_id');
    const desaSelect = document.getElementById(config.desa || 'id_desa');

    if (!provinsiSelect || !kabupatenSelect || !kecamatanSelect || !desaSelect) return;

    const selected = config.selected || {};

    const PLACEHOLDER = {
        kabupaten: '-- Pilih Kabupaten/Kota --',
        kecamatan: '-- Pilih Kecamatan --',
        desa: '-- Pilih Desa/Kelurahan --',
    };

    function buildUrl(baseUrl, id) {
        return String(baseUrl || '').replace('__ID__', encodeURIComponent(id));
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = '';
        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;
        select.appendChild(option);
        select.disabled = true;
    }

    function populateSelect(select, endpoint, placeholder, selectedValue) {
        resetSelect(select, placeholder);

        if (!endpoint) {
            return Promise.resolve();
        }

        return fetch(endpoint, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Gagal memuat data wilayah.');
                }
                return response.json();
            })
            .then(function (items) {
                if (!Array.isArray(items)) items = [];

                items.forEach(function (item) {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.nama;

                    if (String(item.id) === String(selectedValue)) {
                        option.selected = true;
                    }

                    select.appendChild(option);
                });

                select.disabled = false;
            })
            .catch(function () {
                resetSelect(select, placeholder);
            });
    }

    function loadKabupaten(selectedValue) {
        if (!provinsiSelect.value) {
            resetSelect(kabupatenSelect, PLACEHOLDER.kabupaten);
            return Promise.resolve();
        }

        return populateSelect(
            kabupatenSelect,
            buildUrl(config.kabupatenUrl, provinsiSelect.value),
            PLACEHOLDER.kabupaten,
            selectedValue
        );
    }

    function loadKecamatan(selectedValue) {
        if (!kabupatenSelect.value) {
            resetSelect(kecamatanSelect, PLACEHOLDER.kecamatan);
            return Promise.resolve();
        }

        return populateSelect(
            kecamatanSelect,
            buildUrl(config.kecamatanUrl, kabupatenSelect.value),
            PLACEHOLDER.kecamatan,
            selectedValue
        );
    }

    function loadDesa(selectedValue) {
        if (!kecamatanSelect.value) {
            resetSelect(desaSelect, PLACEHOLDER.desa);
            return Promise.resolve();
        }

        return populateSelect(
            desaSelect,
            buildUrl(config.desaUrl, kecamatanSelect.value),
            PLACEHOLDER.desa,
            selectedValue
        );
    }

    provinsiSelect.addEventListener('change', function () {
        resetSelect(kecamatanSelect, PLACEHOLDER.kecamatan);
        resetSelect(desaSelect, PLACEHOLDER.desa);
        loadKabupaten('');
    });

    kabupatenSelect.addEventListener('change', function () {
        resetSelect(desaSelect, PLACEHOLDER.desa);
        loadKecamatan('');
    });

    kecamatanSelect.addEventListener('change', function () {
        loadDesa('');
    });

    // Kembalikan pilihan lama (misalnya setelah validasi server gagal)
    // atau pilihan wilayah yang tersimpan di profil.
    function restoreSelection() {
        resetSelect(kabupatenSelect, PLACEHOLDER.kabupaten);
        resetSelect(kecamatanSelect, PLACEHOLDER.kecamatan);
        resetSelect(desaSelect, PLACEHOLDER.desa);

        if (!provinsiSelect.value) {
            return;
        }

        loadKabupaten(selected.kabupaten).then(function () {
            if (!kabupatenSelect.value) return;
            return loadKecamatan(selected.kecamatan);
        }).then(function () {
            if (!kecamatanSelect.value) return;
            return loadDesa(selected.desa);
        });
    }

    restoreSelection();
})();
