<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pengumuman - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Pengumuman -->
    <link rel="stylesheet" href="{{ asset('assets/css/pengumuman/pengumuman.css') }}">
</head>
<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar__inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand__icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <span class="brand__name">SIPB</span>
                    <span class="brand__tagline">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>

            <nav class="navbar__menu">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('pengumuman.index') }}" class="active">Pengumuman</a>
                <a href="{{ route('riwayat.index') }}">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                <a href="{{ Auth::guard('masyarakat')->check() ? route('laporan.buat') : route('login') }}" class="btn btn--danger btn--sm">
                    <i class="fa-solid fa-bullhorn"></i> Lapor Bencana
                </a>

                @if (Auth::guard('masyarakat')->check())
                    <!-- Aktif jika Masyarakat berhasil Login -->
                    <div class="dropdown">
                        <!-- Mengganti Login menjadi button dengan Username pengguna -->
                        <button class="btn btn--outline btn--sm dropdown-toggle" onclick="toggleDropdown(event)">
                            <i class="fa-solid fa-user"></i> {{ Auth::guard('masyarakat')->user()->nama_masyarakat ?? Auth::guard('masyarakat')->user()->username }} <i class="fa-solid fa-chevron-down" style="margin-left: 0.25rem;"></i>
                        </button>
                        <div class="dropdown-menu" id="accountDropdown">
                            <a href="#" class="dropdown-item">
                                <i class="fa-solid fa-user"></i> Profil
                            </a>
                            <a href="{{ route('laporan.saya') }}" class="dropdown-item laporan-saya">
                                <i>Laporan Saya</i>
                            </a>
                            <a href="{{ route('notifikasi.index') }}" class="dropdown-item notifikasi">
                                <i>Notifikasi</i>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Di non aktifkan jika berhasil login -->
                    <a href="{{ route('login') }}" class="btn btn--outline btn--sm">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="container" style="margin-top: 2rem; margin-bottom: 4rem;">
        <section id="pengumuman">
            <div class="alert-panel">
                <div class="alert-panel__header">
                    <h2 class="card__title card__title--amber">
                        <i class="fa-solid fa-triangle-exclamation text-amber-dark"></i> Peringatan &amp; Pengumuman Resmi
                    </h2>
                    <span class="chip-official">Resmi</span>
                </div>

                <!-- Filter & Search Pengumuman -->
                <div class="report-filter-wrapper" style="margin-top: 1.25rem;">
                    <div class="search">
                        <input type="text" id="pengumuman-search" placeholder="Cari pengumuman atau lokasi...">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    </div>
                </div>

                <div class="alert-list" id="pengumuman-list">
                    <!-- Data diisi oleh JS -->
                </div>

                <div class="pagination-wrapper" id="pagination">
                    <!-- Paginasi di-generate JS -->
                </div>
            </div>
        </section>
    </main>

    <!-- Data pengumuman dari database (laporan disetujui & sedang ditangani) -->
    <script>
        window.pengumumanData = @json($pengumuman);
    </script>
    <!-- JS Pengumuman -->
    <script src="{{ asset('assets/js/pengumuman.js/pengumuman.js') }}"></script>
</body>
</html>