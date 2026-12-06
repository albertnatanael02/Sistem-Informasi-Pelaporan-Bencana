(function () {
    'use strict';

    const POSTS_PER_PAGE = 15;

    let allAnnouncements = [
        { id: 1, tag: 'tag--red', tagText: 'Keracunan MBG', waktu: '18 Nov 2026 • 01:30 WIB', judul: 'Penanganan Darurat Siswa SDN Lengkong 01', deskripsi: 'Tim medis Puskesmas Bojongsoang dan BPBD telah berada di lokasi. Distribusi paket MBG batch pagi dihentikan sementara untuk uji sampel.', lokasi: 'Desa Lengkong, Kec. Bojongsoang' },
        { id: 2, tag: 'tag--blue', tagText: 'Banjir', waktu: '17 Nov 2026 • 19:15 WIB', judul: 'Siaga Luapan Sungai Citarum (Dayeuhkolot)', deskripsi: 'Masyarakat di sekitar Desa Citeureup diimbau mengamankan dokumen penting dan kendaraan ke titik evakuasi Balai Desa.', lokasi: 'Desa Citeureup, Kec. Dayeuhkolot' },
        { id: 3, tag: 'tag--amber', tagText: 'Longsor', waktu: '16 Nov 2026 • 14:00 WIB', judul: 'Waspada Longsor Susulan di Cimenyan', deskripsi: 'Intensitas hujan tinggi berpotensi menyebabkan longsor susulan di sekitar tebing jalan raya Cimenyan.', lokasi: 'Kec. Cimenyan, Kab. Bandung' },
        { id: 4, tag: 'tag--red', tagText: 'Kebakaran', waktu: '15 Nov 2026 • 10:20 WIB', judul: 'Kebakaran Pasar Baru Berhasil Dipadamkan', deskripsi: 'Petugas pemadam kebakaran mengerahkan 6 unit pancar untuk melokalisir api di lantai 2 Pasar Baru.', lokasi: 'Kota Bandung' },
        { id: 5, tag: 'tag--blue', tagText: 'Pohon Tumbang', waktu: '14 Nov 2026 • 16:45 WIB', judul: 'Pembersihan Pohon Tumbang di Dago', kemajuan: 'Lalu lintas kembali normal setelah evakuasi batang pohon besar.', lokasi: 'Jl. Ir. H. Juanda, Kota Bandung' },
        { id: 6, tag: 'tag--red', tagText: 'Keracunan MBG', waktu: '13 Nov 2026 • 09:30 WIB', judul: 'Uji Sampel Makanan SDN Cisalak 01', deskripsi: 'Dinas Kesehatan mengambil sampel makanan untuk diuji laboratorium terkait insiden keracunan.', lokasi: 'SDN Cisalak 01' },
        { id: 7, tag: 'tag--blue', tagText: 'Banjir', waktu: '12 Nov 2026 • 21:00 WIB', judul: 'Genangan Air di Baleendah', deskripsi: 'Ketinggian air mencapai 40cm, warga diimbau waspada terhadap arus listrik.', lokasi: 'Baleendah, Kab. Bandung' },
        { id: 8, tag: 'tag--amber', tagText: 'Cuaca Ekstrem', waktu: '11 Nov 2026 • 15:10 WIB', judul: 'Peringatan Dini Angin Kencang', deskripsi: 'BMKG mengeluarkan peringatan dini potensi angin kencang di wilayah Bandung Raya.', lokasi: 'Bandung Raya' },
        { id: 9, tag: 'tag--red', tagText: 'Kebakaran', waktu: '10 Nov 2026 • 12:00 WIB', judul: 'Kebakaran Lahan Kosong Rawa Mangu', deskripsi: 'Api berhasil dipadamkan dalam waktu 1 jam oleh petugas damkar sektor selatan.', lokasi: 'Kec. Pancoran' },
        { id: 10, tag: 'tag--blue', tagText: 'Banjir', waktu: '09 Nov 2026 • 18:30 WIB', judul: 'Evakuasi Warga Cikijing', deskripsi: 'Tim evakuasi membantu warga lansia keluar dari genangan banjir.', lokasi: 'Kec. Cipatat, Kab. Bogor' },
        { id: 11, tag: 'tag--amber', tagText: 'Longsor', waktu: '08 Nov 2026 • 08:00 WIB',judul: 'Pembersihan Material Longsor Cicaleng', deskripsi: 'Alat berat diturunkan untuk membersihkan material tanah yang menutup badan jalan.', lokasi: 'Kec. Tangerang' },
        { id: 12, tag: 'tag--red', tagText: 'Keracunan MBG', waktu: '07 Nov 2026 • 13:20 WIB', judul: 'Investigasi Dapur Umum MBG', deskripsi: 'Tim gabungan melakukan inspeksi mendadak ke dapur pemasok makanan sekolah.', lokasi: 'Depok' },
        { id: 13, tag: 'tag--blue', tagText: 'Pohon Tumbang', waktu: '06 Nov 2026 • 17:00 WIB', judul: 'Evakuasi Pohon Tumbang di Cimahi', deskripsi: 'Kemacetan sempat terjadi sebelum pohon berhasil dipotong.', lokasi: 'Cimahi' },
        { id: 14, tag: 'tag--amber', tagText: 'Banjir', waktu: '05 Nov 2026 • 20:15 WIB', judul: 'Surutnya Genangan di Banjaran', deskripsi: 'Air mulai surut dan warga mulai membersihkan rumah masing-masing.', lokasi: 'Banjaran, Kab. Bandung' },
        { id: 15, tag: 'tag--red', tagText: 'Kebakaran', waktu: '04 Nov 2026 • 11:40 WIB', judul: 'Kebakaran Ruko Seruni', deskripsi: 'Kerugian ditaksir mencapai ratusan juta rupiah akibat korsleting listrik.', lokasi: 'Kec. Grogol' },
        { id: 16, tag: 'tag--blue', tagText: 'Banjir', waktu: '03 Nov 2026 • 14:00 WIB', judul: 'Siaga Darurat Banjir Bandang', deskripsi: 'Hulu sungai Citarum terpantau mendung tebal, posko siaga diaktifkan.', lokasi: 'Kab. Bandung' }
    ];

    let filteredAnnouncements = [...allAnnouncements];
    let currentPage = 1;

    const searchInput = document.getElementById('pengumuman-search');
    const pengumumanList = document.getElementById('pengumuman-list');
    const paginationContainer = document.getElementById('pagination');

    function renderList(data) {
        if (data.length === 0) {
            pengumumanList.innerHTML = `<p style="text-align: center; padding: 2rem; color: var(--slate-500);">Tidak ada pengumuman ditemukan.</p>`;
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
            item.deskripsi.toLowerCase().includes(keyword) ||
            item.lokasi.toLowerCase().includes(keyword) ||
            item.tagText.toLowerCase().includes(keyword)
        );

        currentPage = 1;
        renderCurrentPage();
    }

    searchInput.addEventListener('input', handleSearch);
    
    renderCurrentPage();
})();