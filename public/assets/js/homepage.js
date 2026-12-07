(function () {
    'use strict';

    const POSTS_PER_PAGE = 5;

    let allIncidents = [
        { id: 1, waktu: '18 Nov 2026<br>01:10 WIB', jenis: 'Keracunan MBG', lokasi: 'SDN Lengkong 01, Desa Lengkong, Bojongsoang', status: 'Sedang Ditangani' },
        { id: 2, waktu: '17 Nov 2026<br>18:45 WIB', jenis: 'Banjir', lokasi: 'Desa Citeureup, Kec. Dayeuhkolot, Kab. Bandung', status: 'Sedang Ditangani' },
        { id: 3, waktu: '16 Nov 2026<br>14:20 WIB', jenis: 'Pohon Tumbang', lokasi: 'Kelurahan Dago, Kec. Coblong, Kota Bandung', status: 'Selesai' },
        { id: 4, waktu: '15 Nov 2026<br>22:30 WIB', jenis: 'Banjir', lokasi: 'Desa Cikijing, Kec. Cipatat, Kab. Bogor', status: 'Sedang Ditangani' },
        { id: 5, waktu: '15 Nov 2026<br>10:15 WIB', jenis: 'Kebakaran Hutan', lokasi: 'Area Rawa Mangu, Kec. Pancoran', status: 'Selesai' },
        { id: 6, waktu: '14 Nov 2026<br>16:20 WIB', jenis: 'Keracunan MBG', lokasi: 'SDN Cisalak 01, Desa Cisalak', status: 'Sedang Ditangani' },
        { id: 7, waktu: '14 Nov 2026<br>09:45 WIB', jenis: 'Longsor', lokasi: 'Jalan Raya Cicaleng, Kec. Tangerang', status: 'Selesai' },
        { id: 8, waktu: '13 Nov 2026<br>19:00 WIB', jenis: 'Banjir', lokasi: 'Desa Mekar Jaya, Kec. Bojongloa', status: 'Sedang Ditangani' },
        { id: 9, waktu: '13 Nov 2026<br>08:30 WIB', jenis: 'Kebakaran', lokasi: 'Ruko Seruni, Kec. Grogol petudan', status: 'Selesai' },
        { id: 10, waktu: '12 Nov 2026<br>21:45 WIB', jenis: 'Keracunan MBG', lokasi: 'SMPN 1 Cimanggu, Depok', status: 'Sedang Ditangani' },
        { id: 11, waktu: '12 Nov 2026<br>14:10 WIB', jenis: 'Pohon Tumbang', lokasi: 'Jalan Cibodas, Kec. Coblong', status: 'Selesai' },
        { id: 12, waktu: '11 Nov 2026<br>11:25 WIB', jenis: 'Banjir', lokasi: 'Desa Sindang Barang, Kec. Cipatat', status: 'Sedang Ditangani' }
    ];

    let filteredIncidents = [...allIncidents];
    let currentPage = 1;

    const searchInput = document.getElementById('report-search');
    const statusFilter = document.getElementById('status-filter');
    const reportTableBody = document.getElementById('report-table-body');
    const paginationContainer = document.getElementById('pagination');

    function renderTable(data) {
        reportTableBody.innerHTML = data.map(item => {
            const parts = item.lokasi.split(',');
            const nama = parts[0].trim();
            const alamat = parts.slice(1).join(',').trim() || nama;

            const googleMapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(
                nama + ", " + alamat
            )}`;

            return `
            <tr>
                <td class="cell-time">${item.waktu}</td>
                <td class="cell-type">${item.jenis}</td>
                <td class="cell-loc">
                    <a href="${googleMapsUrl}" target="_blank" class="map-link-item" title="Buka di Google Maps">
                        <i class="fa-solid fa-map-location-dot text-sky" style="margin-right: 4px;"></i>
                        <strong>${nama}</strong>
                    </a>
                    <div style="font-size: 0.75rem; color: var(--slate-600); margin-top: 0.125rem;">${item.lokasi}</div>
                </td>
                <td><span class="status ${item.status === 'Selesai' ? 'status--done' : 'status--process'}">
                    ${item.status === 'Selesai' ? '<i class="fa-solid fa-check"></i> ' + item.status : '<span class="status__dot"></span> ' + item.status}
                </span></td>
            </tr>`;
        }).join('');

        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(filteredIncidents.length / POSTS_PER_PAGE);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let paginationHTML = '';
        
        // Tombol Sebelumnya (<)
        paginationHTML += `<button class="pagination-btn ${currentPage === 1 ? 'disabled' : ''}" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>&lt;</button>`;

        for (let i = 1; i <= totalPages; i++) {
            paginationHTML += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        // Tombol Selanjutnya (>)
        paginationHTML += `<button class="pagination-btn ${currentPage === totalPages ? 'disabled' : ''}" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>&gt;</button>`;

        paginationContainer.innerHTML = paginationHTML;

        paginationContainer.querySelectorAll('.pagination-btn:not(.disabled)').forEach(btn => {
            btn.addEventListener('click', function () {
                currentPage = parseInt(this.dataset.page);
                renderCurrentPage();
            });
        });
    }

    function renderCurrentPage() {
        const startIdx = (currentPage - 1) * POSTS_PER_PAGE;
        const pageData = filteredIncidents.slice(startIdx, startIdx + POSTS_PER_PAGE);
        renderTable(pageData);
    }

    function handleSearch() {
        const keyword = searchInput.value.trim().toLowerCase();
        const statusValue = statusFilter.value.trim();

        let result = allIncidents.filter(item =>
            item.jenis.toLowerCase().includes(keyword) ||
            item.lokasi.toLowerCase().includes(keyword)
        );

        if (statusValue !== '') {
            result = result.filter(item => item.status === statusValue);
        }

        filteredIncidents = result;
        currentPage = 1;
        renderCurrentPage();
    }

    statusFilter.addEventListener('change', handleSearch);
    
    searchInput.addEventListener('input', handleSearch);
    
    renderCurrentPage();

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