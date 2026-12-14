<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kasus Lengkap - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Riwayat Kasus -->
    <link rel="stylesheet" href="{{ asset('assets/css/riwayat-kasus/riwayat.css') }}">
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
                <a href="{{ route('pengumuman.index') }}">Pengumuman</a>
                <a href="{{ route('riwayat.index') }}" class="active">Riwayat Kasus</a>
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
    <!-- Tabel laporan -->
    <section id="laporan-terkini">
                <div class="card card--padded">
                    <div class="report-header">
                        <div>
                            <h2 class="card__title"><i class="fa-solid fa-list-check text-red-dark"></i> Laporan Terkini Terverifikasi</h2>
                        </div>
                    </div>

                    <div class="report-filter-wrapper">
                        <div class="search">
                            <input type="text" id="report-search" placeholder="Cari jenis bencana atau lokasi...">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        </div>
                        <div class="filter-select-wrap">
                            <select id="status-filter" class="filter-select">
                                <option value="">Semua Status</option>
                                <option value="Sedang Ditangani">Sedang Ditangani</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Waktu Lapor</th>
                                    <th>Jenis Bencana</th>
                                    <th>Lokasi / Sekolah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="report-table-body">
                                <!-- Data akan diisi oleh JS -->
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrapper" id="pagination">
                        <!-- Tombol pagination akan di-generate oleh JS -->
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Data riwayat kasus dari database (laporan disetujui, sedang ditangani/selesai) -->
    <script>
        window.riwayatData = @json($riwayat);
    </script>
    <script src="{{ asset('assets/js/riwayat-kasus/riwayat.js') }}"></script>
    
</body>
</html>