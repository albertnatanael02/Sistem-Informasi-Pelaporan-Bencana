// Custom JavaScript for Masyarakat feature - Draft Offline Functionality
document.addEventListener('DOMContentLoaded', () => {
    // ========================================
    // Draft Offline Functionality (buat-laporan.php)
    // ========================================
    const form = document.getElementById('laporan-form');
    if (form) {
        const draftKey = 'sipb_laporan_draft_' + (window.userId || 'guest');
        const statusDot = document.getElementById('status-dot');
        const statusText = document.getElementById('status-text');
        const fieldIds = ['jenis_bencana', 'desa_id', 'alamat_lokasi', 'tanggal_kejadian', 'waktu_kejadian', 'sekolah_id', 'jumlah_korban', 'judul_laporan', 'deskripsi'];

        // 1. Load Draft on startup if exists
        const savedDraft = localStorage.getItem(draftKey);
        if (savedDraft) {
            try {
                const data = JSON.parse(savedDraft);
                fieldIds.forEach(id => {
                    if (data[id] !== undefined && document.getElementById(id)) {
                        document.getElementById(id).value = data[id];
                    }
                });
                // Trigger MBG toggle if jenis_bencana = 1
                if (data['jenis_bencana'] === '1') {
                    const mbgForm = document.getElementById('mbg_form');
                    if (mbgForm) mbgForm.classList.remove('hidden');
                }
                showStatus('Draft Tersimpan Lokal (Offline)', 'bg-amber-500');
            } catch (e) {
                console.error("Gagal memuat draft", e);
            }
        }
        checkOnlineStatus();

        // 2. Auto-save draft on input change
        fieldIds.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', () => {
                    saveDraftToLocalStorage(draftKey, fieldIds);
                });
                el.addEventListener('change', () => {
                    saveDraftToLocalStorage(draftKey, fieldIds);
                });
            }
        });

        // 3. Toggle MBG Form
        const jenisBencanaEl = document.getElementById('jenis_bencana');
        if (jenisBencanaEl) {
            jenisBencanaEl.addEventListener('change', function() {
                const mbgForm = document.getElementById('mbg_form');
                if (mbgForm) {
                    if (this.value === '1') {
                        mbgForm.classList.remove('hidden');
                    } else {
                        mbgForm.classList.add('hidden');
                    }
                }
                saveDraftToLocalStorage(draftKey, fieldIds);
            });
        }

        // 4. Clear draft on successful submit
        form.addEventListener('submit', () => {
            localStorage.removeItem(draftKey);
        });

        // 5. Network Status listener
        window.addEventListener('online', () => {
            checkOnlineStatus();
            if (localStorage.getItem(draftKey)) {
                if (confirm('Koneksi internet kembali pulih dan ditemukan Draft Laporan tersimpan offline. Apakah Anda ingin mengirimkannya sekarang?')) {
                    form.submit();
                }
            }
        });

        window.addEventListener('offline', () => {
            checkOnlineStatus();
        });
    }

    // ========================================
    // Notification Mark-as-Read (notifikasi.php)
    // ========================================
    const notifElements = document.querySelectorAll('div[id^="notif-"]');
    if (notifElements.length > 0) {
        // Using same relative path as original inline script
        const script = document.currentScript || document.scripts[document.scripts.length - 1];
        const basePath = script ? script.src.replace(/[^/]+$/, '').replace('pages/masyarakat/', '').replace('proses/', '../../proses/') : '../../proses/';
        
        notifElements.forEach(el => {
            fetch('../../proses/proses-mark-read.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: el.id.replace('notif-', '')})
            }).catch(()=>{});
        });
    }
});

// ========================================
// Helper Functions
// ========================================
function saveDraftToLocalStorage(draftKey, fieldIds) {
    const data = {};
    fieldIds.forEach(id => {
        const el = document.getElementById(id);
        if (el) data[id] = el.value;
    });
    localStorage.setItem(draftKey, JSON.stringify(data));
    if (!navigator.onLine) {
        showStatus('Koneksi Terputus - Draft Disimpan Offline', 'bg-red-500');
    } else {
        showStatus('Draft Tersimpan Otomatis', 'bg-blue-500');
    }
}

function showStatus(text, colorClass) {
    const statusTextEl = document.getElementById('status-text');
    const statusDot = document.getElementById('status-dot');
    if (statusTextEl && statusDot) {
        statusTextEl.textContent = text;
        statusDot.className = "w-2 h-2 rounded-full " + colorClass + " animate-pulse";
    }
}

function checkOnlineStatus() {
    const statusDot = document.getElementById('status-dot');
    const statusText = document.getElementById('status-text');
    if (statusDot && statusText) {
        if (navigator.onLine) {
            statusDot.className = "w-2 h-2 rounded-full bg-emerald-500 animate-pulse";
            statusText.textContent = "Online (Siap Kirim)";
        } else {
            statusDot.className = "w-2 h-2 rounded-full bg-red-500 animate-pulse";
            statusText.textContent = "Offline (Mode Draft Aktif)";
        }
    }
}

// Keep manualSaveDraft globally for onclick calls
window.manualSaveDraft = function() {
    const form = document.getElementById('laporan-form');
    if (!form) return;
    const draftKey = 'sipb_laporan_draft_' + (window.userId || 'guest');
    const fieldIds = ['jenis_bencana', 'desa_id', 'alamat_lokasi', 'tanggal_kejadian', 'waktu_kejadian', 'sekolah_id', 'jumlah_korban', 'judul_laporan', 'deskripsi'];
    saveDraftToLocalStorage(draftKey, fieldIds);
    alert('Draft laporan berhasil disimpan secara lokal.');
};