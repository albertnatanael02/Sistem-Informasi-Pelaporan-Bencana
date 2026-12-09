(function () {
    'use strict';

    const POSTS_PER_PAGE = 5;

    const searchInput = document.getElementById('report-search');
    const statusFilter = document.getElementById('status-filter');
    const reportTableBody = document.getElementById('report-table-body');
    const paginationContainer = document.getElementById('pagination');

    let allIncidents = [];
    const rawData = reportTableBody ? reportTableBody.dataset.laporan : '';
    if (rawData) {
        try {
            const parsed = JSON.parse(rawData);
            if (Array.isArray(parsed)) {
                allIncidents = parsed;
            }
        } catch (e) {
            allIncidents = [];
        }
    } else if (Array.isArray(window.laporanTerkini)) {
        allIncidents = window.laporanTerkini;
    }

    let filteredIncidents = [...allIncidents];
    let currentPage = 1;

    function renderTable(data) {
        if (data.length === 0) {
            reportTableBody.innerHTML = `<tr><td colspan="5" style="text-align: center; padding: 2rem; color: var(--slate-500);">Belum ada laporan yang sedang ditangani atau selesai.</td></tr>`;
            paginationContainer.innerHTML = '';
            return;
        }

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
                <td class="cell-action">
                    <a href="${item.detailUrl}" class="btn btn--outline btn--xs">
                        <i class="fa-solid fa-circle-info"></i> Detail
                    </a>
                </td>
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