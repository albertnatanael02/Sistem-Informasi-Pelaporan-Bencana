(function () {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Tab Filter Logic
    const tabAll = document.getElementById('tabAll');
    const tabUnread = document.getElementById('tabUnread');
    const unreadCountEl = document.getElementById('count');

    // Hitung dari data yang benar-benar dirender server (bukan angka dummy).
    let unreadCount = document.querySelectorAll('.item.item-unread').length;
    let activeFilter = 'all';

    function filterItems(type) {
        activeFilter = type;
        const items = document.querySelectorAll('.item');
        items.forEach(function (item) {
            if (type === 'unread') {
                const isUnread = item.classList.contains('item-unread');
                item.style.display = isUnread ? '' : 'none';
            } else {
                item.style.display = '';
            }
        });
    }

    if (tabAll) {
        tabAll.addEventListener('click', function () {
            this.setAttribute('aria-pressed', 'true');
            tabUnread.setAttribute('aria-pressed', 'false');
            filterItems('all');
        });
    }

    if (tabUnread) {
        tabUnread.addEventListener('click', function () {
            this.setAttribute('aria-pressed', 'true');
            tabAll.setAttribute('aria-pressed', 'false');
            filterItems('unread');
        });
    }

    function updateCountDisplay() {
        if (unreadCountEl) {
            unreadCountEl.textContent = unreadCount;
        }
    }

    updateCountDisplay();

    // Item Selection - Show Detail Panel
    const detailPanel = document.getElementById('detail');
    const detailChip = document.getElementById('detail-chip');
    const detailTitle = document.getElementById('detail-title');
    const detailTime = document.getElementById('detail-time');
    const detailText = document.getElementById('detail-text');
    const detailLink = document.getElementById('detail-link');
    const detailClose = document.querySelector('.detail-close');

    document.querySelectorAll('.item').forEach(function (item) {
        item.addEventListener('click', function () {
            const chipClass = this.getAttribute('data-chip');
            const title = this.getAttribute('data-title');
            const time = this.getAttribute('data-time');
            const details = this.getAttribute('data-details');
            const url = this.getAttribute('data-url');
            const readUrl = this.getAttribute('data-read-url');

            // Update detail panel
            detailChip.textContent = chipClass
                ? chipClass.charAt(0).toUpperCase() + chipClass.slice(1)
                : 'Info';
            detailChip.className = 'chip chip-' + (chipClass || 'default');
            detailTitle.textContent = title || '';
            detailTime.textContent = time || '';
            detailText.textContent = details || '';

            // Tombol lihat laporan hanya muncul untuk notifikasi laporan.
            if (detailLink) {
                if (url) {
                    detailLink.href = url;
                    detailLink.hidden = false;
                } else {
                    detailLink.href = '#';
                    detailLink.hidden = true;
                }
            }

            // Tandai sudah dibaca (persisten di server).
            if (this.classList.contains('item-unread')) {
                this.classList.remove('item-unread');
                unreadCount = Math.max(0, unreadCount - 1);
                updateCountDisplay();

                if (readUrl) {
                    fetch(readUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                    })
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error('Gagal menandai notifikasi.');
                            }
                            return response.json();
                        })
                        .then(function (data) {
                            if (typeof data.unread === 'number') {
                                unreadCount = data.unread;
                                updateCountDisplay();
                            }
                        })
                        .catch(function () {
                            // Jika gagal, biarkan tampilan tetap responsif;
                            // status akan disinkronkan saat halaman dimuat ulang.
                        });
                }

                if (activeFilter === 'unread') {
                    filterItems('unread');
                }
            }

            // Show detail panel
            detailPanel.classList.add('active');
            document.body.classList.add('detail-open');
        });
    });

    // Close Detail Panel
    if (detailClose) {
        detailClose.addEventListener('click', function () {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        });
    }

    // Close on outside click
    document.addEventListener('click', function (e) {
        if (
            detailPanel &&
            detailPanel.classList.contains('active') &&
            !detailPanel.contains(e.target) &&
            !e.target.closest('.item')
        ) {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        }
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
