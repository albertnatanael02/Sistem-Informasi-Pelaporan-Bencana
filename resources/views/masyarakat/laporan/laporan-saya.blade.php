<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/laporan-saya.css') }}">
</head>
<body>
    <!-- NAVBAR -->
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
                <a href="/">Beranda</a>
                <a href="/#pengumuman">Pengumuman</a>
                <a href="/#laporan-terkini">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                <a href="#" class="btn btn--outline btn--sm">
                    <i class="fa-solid fa-user"></i> Akun
                </a>
            </div>
        </div>
    </header>

    <!-- Laporan Saya -->
    <section class="laporan-saya">
        <h1>Laporan Kamu</h1>

        <!-- Search Bar -->
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="search-input" class="search-input" placeholder="Cari berdasarkan jenis bencana atau lokasi...">
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Bencana</th>
                        <th>Lokasi / Sekolah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="table-laporan-saya">
                    <!-- Data akan diisi oleh JavaScript -->
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div class="pagination-wrap" id="pagination-container">
            <button id="prev-btn" class="btn btn--outline btn--sm"><i class="fa-solid fa-chevron-left"></i></button>
            <span id="page-info" style="font-size: 0.875rem; font-weight: 600;">Halaman 1 dari 1</span>
            <button id="next-btn" class="btn btn--outline btn--sm"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </section>

    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/laporan-saya.js') }}"></script>
</body>
</html>