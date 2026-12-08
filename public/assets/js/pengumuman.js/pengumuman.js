(function () {
    'use strict';

    const POSTS_PER_PAGE = 15;

    // Data berasal dari database (dikirim controller lewat window.pengumumanData).
    const allAnnouncements = Array.isArray(window.pengumumanData) ? window.pengumumanData : [];

    let filteredAnnouncements = [...allAnnouncements];
    let currentPage = 1;

    const searchInput = document.getElementById('pengumuman-search');
    const pengumumanList = document.getElementById('pengumuman-list');
    const paginationContainer = document.getElementById('pagination');

    function renderList(data) {
        if (data.length === 0) {
            pengumumanList.innerHTML = `<p style="text-align: center; padding: 2rem; color: var(--slate-500);">Belum ada pengumuman. Pengumuman muncul dari laporan yang sudah disetujui dan sedang ditangani.</p>`;
            paginationContainer.innerHTML = '';
            return;
        }

        pengumumanList.innerHTML = data.map(item => `
            <div class="alert-item">
                <div class="alert-item__meta">
                    <span class="tag ${item.tag}">${item.tagText}</span>
                    <span class="muted">${item.waktu}</span>
                </div>
                <h3>${item.judul}</h3>
                <p>${item.deskripsi || item.kemajuan || ''}</p>
                <div class="alert-item__loc"><i class="fa-solid fa-location-dot text-red-dark"></i> ${item.lokasi}</div>
            </div>
        `).join('');

        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(filteredAnnouncements.length / POSTS_PER_PAGE);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let paginationHTML = '';
        
        // Tombol Sebelumnya (<)
        paginationHTML += `<button class="pagination-btn ${currentPage === 1 ? 'disabled' : ''}" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left"></i></button>`;

        for (let i = 1; i <= totalPages; i++) {
            paginationHTML += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        // Tombol Selanjutnya (>)
        paginationHTML += `<button class="pagination-btn ${currentPage === totalPages ? 'disabled' : ''}" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}><i class="fa-solid fa-chevron-right"></i></button>`;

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
        const pageData = filteredAnnouncements.slice(startIdx, startIdx + POSTS_PER_PAGE);
        renderList(pageData);
    }

    function handleSearch() {
        const keyword = searchInput.value.trim().toLowerCase();

        filteredAnnouncements = allAnnouncements.filter(item =>
            item.judul.toLowerCase().includes(keyword) ||
            (item.deskripsi || item.kemajuan || '').toLowerCase().includes(keyword) ||
            item.lokasi.toLowerCase().includes(keyword) ||
            item.tagText.toLowerCase().includes(keyword)
        );

        currentPage = 1;
        renderCurrentPage();
    }

    searchInput.addEventListener('input', handleSearch);

    renderCurrentPage();

    /* ---------- Dropdown Akun ---------- */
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
