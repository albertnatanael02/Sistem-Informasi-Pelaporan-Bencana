<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - Lapor Bencana</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/notifikasi.css') }}">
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
                @if (Auth::guard('masyarakat')->check())
                                    <!-- Aktif jika Masyarakat berhasil Login -->
                    <div class="dropdown">
                        <!-- Mengganti Login menjadi button dengan Username pengguna  -->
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
                    <a href="{{ route('login') }}" class="btn btn--outline btn--sm">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Layout untuk Notifikasi -->
    <main class="layout">
        <h1>Notifikasi</h1>

        <section class="list" aria-label="Daftar notifikasi">
            <!-- Tabs Filter -->
            <div class="tabs" role="group" aria-label="Filter notifikasi">
                <button type="button" id="tabAll" class="tab" aria-pressed="true">Semua</button>
                <button type="button" id="tabUnread" class="tab" aria-pressed="false">Belum dibaca (<span id="count">2</span>)</button>
            </div>

            <h2 class="group-title">Hari Ini</h2>

            <!-- Item 1: Penanganan -->
            <button type="button" class="item item-unread" data-id="1" data-title="Laporan sedang ditangani" data-chip="penanganan" data-time="Hari ini, 10.05" data-details="LB-051226-0012 kini Sedang Ditangani oleh BPBD. Tim menuju lokasi dan berkoordinasi dengan PMI.">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Laporan sedang ditangani</span>
                        <span class="chip chip-penanganan">Penanganan</span>
                    </span>
                    <span class="item-text">LB-051226-0012 kini Sedang Ditangani oleh BPBD.</span>
                    <span class="item-time">Hari ini, 10.05</span>
                </span>
            </button>

            <!-- Item 2: Verifikasi -->
            <button type="button" class="item item-unread" data-id="2" data-title="Laporan terverifikasi" data-chip="verifikasi" data-time="Hari Ini, 08.40" data-details="LB-051226-0012 telah resmi diverifikasi dengan tingkat keparahan Tinggi.">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Laporan terverifikasi</span>
                        <span class="chip chip-verifikasi">Verifikasi</span>
                    </span>
                    <span class="item-text">LB-051226-0012 telah resmi dengan tingkat keparahan Tinggi.</span>
                    <span class="item-time">Hari Ini, 08.40</span>
                </span>
            </button>

            <!-- Item 3: Diterima -->
            <button type="button" class="item" data-id="3" data-title="Laporan diterima" data-chip="diterima" data-time="Hari Ini, 07.52" data-details="LB-051226-0012 berstatus Menunggu Verifikasi.">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Laporan diterima</span>
                        <span class="chip chip-diterima">Diterima</span>
                    </span>
                    <span class="item-text">LB-051226-0012 berstatus Menunggu Verifikasi.</span>
                    <span class="item-time">Hari Ini, 07.52</span>
                </span>
            </button>

            <h2 class="group-title">Sebelumnya</h2>

            <!-- Item 4: Ditolak -->
            <button type="button" class="item" data-id="4" data-title="Laporan ditolak" data-chip="ditolak" data-time="28 Nov, 14.20" data-details="LB-281126-0003 tidak dapat diproses." data-reason="Alasan: lokasi tidak sesuai wilayah">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Laporan ditolak</span>
                        <span class="chip chip-ditolak">Ditolak</span>
                    </span>
                    <span class="item-text">LB-281126-0003 tidak dapat diproses.</span>
                    <span class="item-reason">Alasan: lokasi tidak sesuai wilayah</span>
                    <span class="item-time">28 Nov, 14.20</span>
                </span>
            </button>

            <!-- Item 5: Verifikasi -->
            <button type="button" class="item" data-id="5" data-title="Laporan Diverifikasi" data-chip="verifikasi" data-time="27 Nov, 16.30" data-details="LB-051126-0008 telah diverifikasi.">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Laporan Diverifikasi</span>
                        <span class="chip chip-verifikasi">Verifikasi</span>
                    </span>
                    <span class="item-text">LB-051126-0008 telah resmi diverifikasi.</span>
                    <span class="item-time">27 Nov, 16.30</span>
                </span>
            </button>

            <!-- Item 6: Penanganan Selesai -->
            <button type="button" class="item" data-id="6" data-title="Penanganan selesai" data-chip="selesai" data-time="25 Nov, 09.15" data-details="Laporan tersebut telah selesai ditangani.">
                <span class="dot" aria-hidden="true"></span>
                <span class="item-body">
                    <span class="item-row">
                        <span class="item-title">Penanganan selesai</span>
                        <span class="chip chip-selesai">Selesai</span>
                    </span>
                    <span class="item-text">Laporan tersebut telah selesai ditangani.</span>
                    <span class="item-time">25 Nov, 09.15</span>
                </span>
            </button>
        </section>

        <!-- Detail notifikasi terpilih -->
        <aside class="detail" id="detail" aria-label="Detail notifikasi">
            <button type="button" class="detail-close" aria-label="Tutup detail">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <span class="chip chip-default" id="detail-chip"></span>
            <h3 class="detail-title" id="detail-title"></h3>
            <p class="detail-time" id="detail-time"></p>
            <p class="detail-text" id="detail-text"></p>
            <button type="button" class="btn btn--outline btn--sm">Lihat laporan</button>
        </aside>
    </main>

    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/notifikasi.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>