<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPB - Sistem Informasi Pelaporan dan Pengelolaan Bencana</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- 1. TOP BAR -->
    <div class="topbar">
        <div class="container topbar__inner">
            <div class="topbar__info">
                <span><i class="fa-solid fa-phone-volume text-red"></i> Call Center Darurat: <strong>112 / (022) 123-4567</strong></span>
                <span class="topbar__sep">|</span>
                <span class="topbar__official"><i class="fa-solid fa-shield-halved text-emerald"></i> Layanan Pelaporan Resmi BPBD &amp; Dinas Terkait</span>
            </div>
            <div>
                
                    <a href="#" class="topbar__login">
                        <i class="fa-solid fa-right-to-bracket text-amber"></i> Login
                    </a>
                
            </div>
        </div>
    </div>

    <!-- 2. NAVBAR -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="/" class="brand">
                <div class="brand__icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <span class="brand__name">SIPB</span>
                    <span class="brand__tagline">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="/" class="active">Beranda</a>
                <a href="#peta-bencana">Peta Bencana</a>
                <a href="#pengumuman">Pengumuman</a>
                <a href="#laporan-terkini">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                <a href="#" class="btn btn--outline btn--sm navbar__check">
                    <i class="fa-solid fa-magnifying-glass"></i> Cek Status
                </a>
                <a href="#" class="btn btn--danger btn--sm">
                    <i class="fa-solid fa-bullhorn"></i> Lapor Bencana
                </a>
            </div>
        </div>
    </header>

    <!-- 3. HERO -->
    <section class="hero">
        <div class="container hero__grid">
            <div class="hero__content">
                <div class="badge-live">
                    <span class="badge-live__dot"></span>
                    Tanggap Darurat 24 Jam — Tanpa Wajib Akun
                </div>
                <h1>Laporkan Kejadian Darurat &amp; Bencana di Sekitar Anda Secara Cepat.</h1>
                <p>
                    Platform resmi pelaporan bencana alam (banjir, longsor, kebakaran) maupun kejadian luar biasa seperti
                    <strong>Keracunan Makan Bergizi Gratis (MBG)</strong> di lingkungan sekolah.
                </p>
                <div class="hero__actions">
                    <a href="#" class="btn btn--danger btn--lg">
                        <i class="fa-solid fa-pen-to-square"></i> Buat Laporan Sekarang
                    </a>
                    <a href="#" class="btn btn--glass btn--lg">
                        <i class="fa-solid fa-barcode"></i> Lacak Kode Unik Laporan
                    </a>
                </div>
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat__icon text-amber"><i class="fa-solid fa-truck-medical"></i></div>
                    <div class="stat__value">4</div>
                    <div class="stat__label">Kasus Sedang Ditangani</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-emerald"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat__value">28</div>
                    <div class="stat__label">Kasus Selesai Tertangani</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-red"><i class="fa-solid fa-bell"></i></div>
                    <div class="stat__value">2</div>
                    <div class="stat__label">Peringatan Darurat Aktif</div>
                </div>
                <div class="stat">
                    <div class="stat__icon text-sky"><i class="fa-solid fa-school"></i></div>
                    <div class="stat__value">5</div>
                    <div class="stat__label">Sekolah Terdaftar (MBG)</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PETA -->
    <section id="peta-bencana" class="container map-section">
        <div class="card map-card">
            <div class="map-card__header">
                <div>
                    <h2 class="card__title"><i class="fa-solid fa-map-location-dot text-red-dark"></i> Peta Sebaran Bencana Terverifikasi</h2>
                    <p class="card__subtitle">Menampilkan titik kejadian resmi yang telah diverifikasi oleh petugas wilayah.</p>
                </div>
                <div class="search">
                    <input type="text" id="map-search" placeholder="Cari wilayah atau jenis bencana...">
                    <button type="button" class="btn btn--dark btn--sm">Cari</button>
                </div>
            </div>
            <div id="map"></div>
        </div>
    </section>

    <!-- 5. KONTEN UTAMA -->
    <main class="container main">
        <div class="main__grid">

            <!-- Pengumuman -->
            <aside id="pengumuman">
                <div class="alert-panel">
                    <div class="alert-panel__header">
                        <h2 class="card__title card__title--amber"><i class="fa-solid fa-triangle-exclamation text-amber-dark"></i> Peringatan &amp; Pengumuman</h2>
                        <span class="chip-official">Resmi</span>
                    </div>

                    <div class="alert-list">
                        <div class="alert-item">
                            <div class="alert-item__meta">
                                <span class="tag tag--red">Keracunan MBG</span>
                                <span class="muted">18 Nov 2026 • 01:30 WIB</span>
                            </div>
                            <h3>Penanganan Darurat Siswa SDN Lengkong 01</h3>
                            <p>Tim medis Puskesmas Bojongsoang dan BPBD telah berada di lokasi. Distribusi paket MBG batch pagi dihentikan sementara untuk uji sampel.</p>
                            <div class="alert-item__loc"><i class="fa-solid fa-location-dot text-red-dark"></i> Desa Lengkong, Kec. Bojongsoang</div>
                        </div>

                        <div class="alert-item">
                            <div class="alert-item__meta">
                                <span class="tag tag--blue">Banjir</span>
                                <span class="muted">17 Nov 2026 • 19:15 WIB</span>
                            </div>
                            <h3>Siaga Luapan Sungai Citarum (Dayeuhkolot)</h3>
                            <p>Masyarakat di sekitar Desa Citeureup diimbau mengamankan dokumen penting dan kendaraan ke titik evakuasi Balai Desa.</p>
                            <div class="alert-item__loc"><i class="fa-solid fa-location-dot text-blue"></i> Desa Citeureup, Kec. Dayeuhkolot</div>
                        </div>
                    </div>

                    <a href="#" class="btn btn--amber btn--block btn--xs">Lihat Semua Pengumuman</a>
                </div>
            </aside>

            <!-- Tabel laporan -->
            <section id="laporan-terkini">
                <div class="card card--padded">
                    <div class="report-header">
                        <div>
                            <h2 class="card__title"><i class="fa-solid fa-list-check text-red-dark"></i> Laporan Terkini Terverifikasi</h2>
                            <p class="card__subtitle">Identitas pelapor (NIK &amp; Nama) disembunyikan demi perlindungan privasi.</p>
                        </div>
                        <a href="#" class="link-more">
                            Riwayat Kasus Lengkap <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Waktu Lapor</th>
                                    <th>Jenis Bencana</th>
                                    <th>Lokasi / Sekolah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="cell-time">18 Nov 2026<br>01:10 WIB</td>
                                    <td class="cell-type">Keracunan MBG</td>
                                    <td class="cell-loc"><strong>SDN Lengkong 01</strong><br>Desa Lengkong, Bojongsoang</td>
                                    <td><span class="status status--process"><span class="status__dot"></span> Sedang Ditangani</span></td>
                                </tr>
                                <tr>
                                    <td class="cell-time">17 Nov 2026<br>18:45 WIB</td>
                                    <td class="cell-type">Banjir</td>
                                    <td class="cell-loc">Desa Citeureup, Kec. Dayeuhkolot,<br>Kab. Bandung</td>
                                    <td><span class="status status--process"><span class="status__dot"></span> Sedang Ditangani</span></td>
                                </tr>
                                <tr>
                                    <td class="cell-time">16 Nov 2026<br>14:20 WIB</td>
                                    <td class="cell-type">Pohon Tumbang</td>
                                    <td class="cell-loc">Kelurahan Dago, Kec. Coblong,<br>Kota Bandung</td>
                                    <td><span class="status status--done"><i class="fa-solid fa-check"></i> Selesai</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- 6. FOOTER -->
    <footer class="footer">
        <div class="container footer__inner">
            <div>
                <p class="footer__title">SIPB — Sistem Informasi Pelaporan dan Pengelolaan Bencana</p>
                <p>Data yang ditampilkan pada halaman publik telah melalui verifikasi petugas berwenang.</p>
            </div>
            <div class="footer__right">
                <p>&copy; 2026 Kelompok 4 - Rekayasa Perangkat Lunak.</p>
                <p class="footer__muted">Mendukung Pelaporan Bencana Umum &amp; Kasus MBG Sekolah.</p>
            </div>
        </div>
    </footer>

    <!-- Leaflet JS (Libary JS) & Script Utama -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="../assets/js/masyarakat.js"></script>
</body>
</html>