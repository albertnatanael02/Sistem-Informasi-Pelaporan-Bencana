(function () {
    'use strict';

    // Data laporan diambil dari server dan sudah difilter berdasarkan
    // id_masyarakat yang sedang login (lihat LaporanController::laporanSaya).
    const daftarLaporan = Array.isArray(window.laporanSayaData) ? window.laporanSayaData : [];

    let currentPage = 1;
    const itemsPerPage = 6;
    let filteredData = [...daftarLaporan];

    // Mapping status untuk badge
    function getStatusBadgeClass(status) {
        const statusLower = (status || '').toLowerCase();
        if (statusLower === 'selesai' || statusLower === 'terverifikasi' || statusLower === 'disetujui') {
            return 'badge--success';
        } else if (statusLower === 'ditolak') {
            return 'badge--danger';
        } else {
            return 'badge--warning';
        }
    }

    function createCell(text, className) {
        const td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = text;
        return td;
    }

    function createRow(item, displayNo) {
        const tr = document.createElement('tr');

        // No
        tr.appendChild(createCell(displayNo, 'cell-no'));

        // Jenis Bencana
        tr.appendChild(createCell(item.jenisBencana || 'Tidak Diketahui', 'cell-type'));

        // Lokasi / Sekolah
        const tdLokasi = document.createElement('td');
        tdLokasi.className = 'cell-loc';

        const mapLink = document.createElement('a');
        mapLink.href = item.detailUrl || '#';
        mapLink.className = 'map-link-item';
        mapLink.title = 'Lihat detail laporan';

        const mapIcon = document.createElement('i');
        mapIcon.className = 'fa-solid fa-map-location-dot text-sky';
        mapIcon.style.marginRight = '4px';

        const lokasiText = document.createElement('strong');
        lokasiText.textContent = item.lokasi || 'Lokasi Tidak Terdata';

        mapLink.appendChild(mapIcon);
        mapLink.appendChild(lokasiText);
        tdLokasi.appendChild(mapLink);

        const desaText = document.createElement('div');
        desaText.style.fontSize = '0.75rem';
        desaText.style.color = 'var(--slate-600)';
        desaText.style.marginTop = '0.125rem';
        desaText.textContent = item.desa || 'Lokasi Tidak Terdata';
        tdLokasi.appendChild(desaText);

        tr.appendChild(tdLokasi);

        // Status
        const tdStatus = document.createElement('td');
        tdStatus.className = 'cell-status';
        const spanBadge = document.createElement('span');
        spanBadge.className = 'badge ' + getStatusBadgeClass(item.statusVerifikasi);
        spanBadge.textContent = item.statusVerifikasi || '-';
        tdStatus.appendChild(spanBadge);

        // Tampilkan badge "Selesai" jika penanganan laporan sudah selesai.
        if (item.statusPenanganan === 'Selesai') {
            const spanSelesai = document.createElement('span');
            spanSelesai.className = 'badge badge--success';
            spanSelesai.style.marginLeft = '0.25rem';
            spanSelesai.textContent = 'Selesai';
            tdStatus.appendChild(spanSelesai);
        }
        tr.appendChild(tdStatus);

        // Update
        const tdUpdate = document.createElement('td');
        tdUpdate.className = 'cell-update';

        if (item.detailUrl) {
            const detailLink = document.createElement('a');
            detailLink.href = item.detailUrl;
            detailLink.className = 'btn btn--outline btn--sm update-btn';
            detailLink.style.marginRight = '0.35rem';

            const detailIcon = document.createElement('i');
            detailIcon.className = 'fa-solid fa-circle-info';
            detailLink.appendChild(detailIcon);
            detailLink.appendChild(document.createTextNode(' Detail'));

            tdUpdate.appendChild(detailLink);
        }

        if (item.updateUrl && item.canUpdate !== false) {
            const updateLink = document.createElement('a');
            updateLink.href = item.updateUrl;
            updateLink.className = 'btn btn--outline btn--sm update-btn';

            const updateIcon = document.createElement('i');
            updateIcon.className = 'fa-solid fa-pencil';
            updateLink.appendChild(updateIcon);
            updateLink.appendChild(document.createTextNode(' Update'));

            tdUpdate.appendChild(updateLink);
        }
        tr.appendChild(tdUpdate);

        return tr;
    }

    function renderEmptyRow(tbody, message) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 5;
        td.style.textAlign = 'center';
        td.style.color = 'var(--slate-500)';
        td.style.padding = '2rem';
        td.textContent = message;
        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    // Render tabel dan paginasi
    function renderApp() {
        const tbody = document.getElementById('table-laporan-saya');
        const pageInfo = document.getElementById('page-info');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');

        if (!tbody) return;

        tbody.innerHTML = '';

        const totalPages = Math.ceil(filteredData.length / itemsPerPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * itemsPerPage;
        const endIdx = startIdx + itemsPerPage;
        const currentItems = filteredData.slice(startIdx, endIdx);

        if (currentItems.length === 0) {
            const message = daftarLaporan.length === 0
                ? 'Laporan kamu belum ada.'
                : 'Tidak ada laporan yang ditemukan.';
            renderEmptyRow(tbody, message);
        } else {
            currentItems.forEach(function (item, index) {
                tbody.appendChild(createRow(item, startIdx + index + 1));
            });
        }

        // Update info halaman
        if (pageInfo) {
            pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;
        }

        // Update tombol paginasi
        if (prevBtn) prevBtn.disabled = currentPage === 1;
        if (nextBtn) nextBtn.disabled = currentPage === totalPages || totalPages === 0;
    }

    // Event Listener Pencarian
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function (e) {
            const keyword = e.target.value.toLowerCase().trim();
            filteredData = daftarLaporan.filter(function (item) {
                return (item.jenisBencana || '').toLowerCase().includes(keyword) ||
                       (item.lokasi || '').toLowerCase().includes(keyword) ||
                       (item.desa || '').toLowerCase().includes(keyword);
            });
            currentPage = 1; // Reset ke halaman pertama saat mencari
            renderApp();
        });
    }

    // Tombol Navigasi Paginasi
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderApp();
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage) || 1;
            if (currentPage < totalPages) {
                currentPage++;
                renderApp();
            }
        });
    }

    // Inisialisasi Awal
    document.addEventListener('DOMContentLoaded', function () {
        renderApp();
    });

    // Dropdown toggle logic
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

})();
