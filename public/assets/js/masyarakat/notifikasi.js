(function () {
    'use strict';

    // Tab Filter Logic
    const tabAll = document.getElementById('tabAll');
    const tabUnread = document.getElementById('tabUnread');
    const unreadCountEl = document.getElementById('count');

    // Dummy unread count
    let unreadCount = 2;

    function filterItems(type) {
        const items = document.querySelectorAll('.item');
        items.forEach(function(item) {
            if (type === 'unread') {
                const isUnread = item.classList.contains('item-unread');
                item.style.display = isUnread ? '' : 'none';
            } else {
                item.style.display = '';
            }
        });
    }

    if (tabAll) {
        tabAll.addEventListener('click', function() {
            this.setAttribute('aria-pressed', 'true');
            tabUnread.setAttribute('aria-pressed', 'false');
            filterItems('all');
        });
    }

    if (tabUnread) {
        tabUnread.addEventListener('click', function() {
            this.setAttribute('aria-pressed', 'true');
            tabAll.setAttribute('aria-pressed', 'false');
            filterItems('unread');
        });
    }

    // Update unread count display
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
    const detailClose = document.querySelector('.detail-close');

    document.querySelectorAll('.item').forEach(function(item) {
        item.addEventListener('click', function() {
            const chipClass = this.getAttribute('data-chip');
            const title = this.getAttribute('data-title');
            const time = this.getAttribute('data-time');
            const details = this.getAttribute('data-details');
            const reason = this.getAttribute('data-reason');

            // Update detail panel
            detailChip.textContent = chipClass ? chipClass.charAt(0).toUpperCase() + chipClass.slice(1) : 'Info';
            detailChip.className = 'chip chip-' + (chipClass || 'default');
            detailTitle.textContent = title || '';
            detailTime.textContent = time || '';
            detailText.textContent = details || '';

            if (reason) {
                const existingReason = detailPanel.querySelector('.detail-reason');
                if (!existingReason) {
                    const reasonEl = document.createElement('p');
                    reasonEl.className = 'detail-reason';
                    reasonEl.style.color = 'var(--slate-500)';
                    reasonEl.style.fontSize = '0.875rem';
                    reasonEl.style.marginTop = '0.5rem';
                    reasonEl.textContent = reason;
                    detailText.parentNode.insertBefore(reasonEl, detailPanel.querySelector('.btn'));
                }
            }

            // Mark as read
            if (item.classList.contains('item-unread')) {
                item.classList.remove('item-unread');
                unreadCount = Math.max(0, unreadCount - 1);
                updateCountDisplay();
            }

            // Show detail panel
            detailPanel.classList.add('active');
            document.body.classList.add('detail-open');
        });
    });

    // Close Detail Panel
    if (detailClose) {
        detailClose.addEventListener('click', function() {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        });
    }

        // Close on outside click
    document.addEventListener('click', function(e) {
        if (detailPanel.classList.contains('active') && !detailPanel.contains(e.target) && !e.target.classList.contains('item')) {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        }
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

})();;