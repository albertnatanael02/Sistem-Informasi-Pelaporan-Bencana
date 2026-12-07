(function () {
    'use strict';

    // Dummy data laporan yang diperbanyak untuk uji paginasi & pencarian
    const daftarLaporan = [
        {
            id: 1,
            jenisBencana: 'Banjir',
            lokasi: 'Desa Citeureup, Kec. Dayeuhkolot, Kab. Bandung',
            statusVerifikasi: 'Sedang Ditangani'
        },
        {
            id: 2,
            jenisBencana: 'Gempa',
            lokasi: 'Kelurahan Dago, Kec. Coblong, Kota Bandung',
            statusVerifikasi: 'Terverifikasi'
        },
        {
            id: 3,
            jenisBencana: 'Kebakaran',
            lokasi: 'Ruko Seruni, Kec. Grogol petudan',
            statusVerifikasi: 'Ditolak'
        },
        {
            id: 4,
            jenisBencana: 'Keracunan MBG',
            lokasi: 'SMPN 1 Cimanggu, Depok',
            statusVerifikasi: 'Menunggu Verifikasi'
        },
        {
            id: 5,
            jenisBencana: 'Pohon Tumbang',
            lokasi: 'Jl. Merdeka No. 45, Kota Bogor',
            statusVerifikasi: 'Terverifikasi'
        },
        {
            id: 6,
            jenisBencana: 'Tanah Longsor',
            lokasi: 'Kp. Cibadak, Desa Pasirlangu, Kec. Cisarua',
            statusVerifikasi: 'Sedang Ditangani'
        }
    ];

    let currentPage = 1;
    const itemsPerPage = 6;
    let filteredData = [...daftarLaporan];

    // Mapping status untuk badge
    function getStatusBadgeClass(status) {
        const statusLower = status.toLowerCase();
        if (statusLower === 'terverifikasi' || statusLower === 'disetujui') {
            return 'badge--success';
        } else if (statusLower === 'ditolak') {
            return 'badge--danger';
        } else {
            return 'badge--warning';
        }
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
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 4;
            td.style.textAlign = 'center';
            td.style.color = 'var(--slate-500)';
            td.textContent = 'Tidak ada laporan yang ditemukan.';
            tr.appendChild(td);
            tbody.appendChild(tr);
        } else {
            currentItems.forEach(function(item, index) {
                const tr = document.createElement('tr');

                // No
                const tdNo = document.createElement('td');
                tdNo.textContent = startIdx + index + 1;
                tr.appendChild(tdNo);

                // Jenis Bencana
                const tdJenis = document.createElement('td');
                tdJenis.textContent = item.jenisBencana;
                tr.appendChild(tdJenis);

                // Lokasi
                const tdLokasi = document.createElement('td');
                tdLokasi.textContent = item.lokasi;
                tr.appendChild(tdLokasi);

                // Status dengan Badge
                const tdStatus = document.createElement('td');
                const spanBadge = document.createElement('span');
                spanBadge.className = 'badge ' + getStatusBadgeClass(item.statusVerifikasi);
                spanBadge.textContent = item.statusVerifikasi;
                tdStatus.appendChild(spanBadge);
                tr.appendChild(tdStatus);

                tbody.appendChild(tr);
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
        searchInput.addEventListener('input', function(e) {
            const keyword = e.target.value.toLowerCase().trim();
            filteredData = daftarLaporan.filter(function(item) {
                return item.jenisBencana.toLowerCase().includes(keyword) ||
                       item.lokasi.toLowerCase().includes(keyword);
            });
            currentPage = 1; // Reset ke halaman pertama saat mencari
            renderApp();
        });
    }

    // Tombol Navigasi Paginasi
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');

    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            if (currentPage > 1) {
                currentPage--;
                renderApp();
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage) || 1;
            if (currentPage < totalPages) {
                currentPage++;
                renderApp();
            }
        });
    }

    // Inisialisasi Awal
    document.addEventListener('DOMContentLoaded', function() {
        renderApp();
    });

    // Dropdown toggle logic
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