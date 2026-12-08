(function () {
    'use strict';

   
    const tabAll = document.getElementById('tabAll');
    const tabUnread = document.getElementById('tabUnread');
    const unreadCountEl = document.getElementById('count');

    // Data Dummy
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

   
    function updateCountDisplay() {
        if (unreadCountEl) {
            unreadCountEl.textContent = unreadCount;
        }
    }

    updateCountDisplay();

  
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

            
            detailChip.textContent = chipClass ? chipClass.charAt(0).toUpperCase() + chipClass.slice(1) : 'Info';
            detailChip.className = 'chip chip-' + (chipClass || 'default');
            detailTitle.textContent = title || '';
            detailTime.textContent = time || '';
            detailText.textContent = details || '';

            // Handle reason
            const existingReason = detailPanel.querySelector('.detail-reason');
            if (existingReason) existingReason.remove();

            if (reason) {
                const reasonEl = document.createElement('p');
                reasonEl.className = 'detail-reason';
                reasonEl.style.color = 'var(--slate-500)';
                reasonEl.style.fontSize = '0.875rem';
                reasonEl.style.marginTop = '0.5rem';
                reasonEl.textContent = reason;
                detailText.parentNode.insertBefore(reasonEl, detailPanel.querySelector('.btn'));
            }

            
            if (item.classList.contains('item-unread')) {
                item.classList.remove('item-unread');
                unreadCount = Math.max(0, unreadCount - 1);
                updateCountDisplay();
            }

            
            detailPanel.classList.add('active');
            document.body.classList.add('detail-open');
        });
    });

   
    if (detailClose) {
        detailClose.addEventListener('click', function() {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        });
    }

   
    document.addEventListener('click', function(e) {
        if (detailPanel.classList.contains('active') && !detailPanel.contains(e.target) && !e.target.closest('.item')) {
            detailPanel.classList.remove('active');
            document.body.classList.remove('detail-open');
        }
    });

})();