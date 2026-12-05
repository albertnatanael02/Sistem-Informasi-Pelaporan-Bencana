/**
 * SIPB - Script halaman beranda
 * Inisialisasi peta Leaflet (berpusat di Bandung) dan pencarian marker.
 */
(function () {
    'use strict';

    const MAP_CENTER = [-6.9685, 107.6385];
    const MAP_ZOOM = 12;

    // Data dummy; ganti dengan hasil fetch API (mis. /api/laporan/terverifikasi)
    const incidents = [
        { lat: -6.9745, lng: 107.6392, jenis: 'Keracunan MBG', lokasi: 'SDN Lengkong 01', status: 'Sedang Ditangani' },
        { lat: -6.9850, lng: 107.6250, jenis: 'Banjir', lokasi: 'Desa Citeureup', status: 'Sedang Ditangani' },
    ];

    const map = L.map('map').setView(MAP_CENTER, MAP_ZOOM);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const markerLayer = L.layerGroup().addTo(map);

    function renderMarkers(data) {
        markerLayer.clearLayers();
        data.forEach(({ lat, lng, jenis, lokasi, status }) => {
            L.marker([lat, lng])
                .bindPopup(`<b>${jenis} - ${lokasi}</b><br>Status: ${status}`)
                .addTo(markerLayer);
        });
    }

    renderMarkers(incidents);

    // Pencarian sederhana berdasarkan jenis / lokasi
    const searchInput = document.getElementById('map-search');
    const searchButton = searchInput.nextElementSibling;

    function handleSearch() {
        const keyword = searchInput.value.trim().toLowerCase();
        const filtered = keyword
            ? incidents.filter(i => `${i.jenis} ${i.lokasi}`.toLowerCase().includes(keyword))
            : incidents;
        renderMarkers(filtered);
    }

    searchButton.addEventListener('click', handleSearch);
    searchInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') handleSearch();
    });
})();
