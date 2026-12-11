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
                <a href="/#pengumuman">Pengumumann</a>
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
                            <a href="{{ route('profil.index') }}" class="dropdown-item">
                                <i class="fa-solid fa-user"></i> Profil
                            </a>
                            <a href="{{ route('laporan.saya') }}" class="dropdown-item">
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

    <!-- Laporan Saya -->
    <section class="laporan-saya">
        <h1>Laporan Kamu</h1>

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 0.875rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #dc2626; padding: 0.875rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-laporan-saya">
                    @if($laporans->isEmpty())
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--slate-500); padding: 2rem;">
                                Laporan kamu belum ada.
                            </td>
                        </tr>
                    @else
                        @foreach($laporans as $index => $laporan)
                            <tr>
                                <td class="cell-no">{{ $index + 1 }}</td>
                                <td class="cell-type">{{ $laporan->jenisBencana->nama_bencana ?? 'Tidak Diketahui' }}</td>
                                <td class="cell-loc">
                                    <a href="{{ route('laporan.saya.detail', $laporan->id_laporan) }}" class="map-link-item" title="Lihat detail laporan">
                                        <i class="fa-solid fa-map-location-dot text-sky" style="margin-right: 4px;"></i>
                                        <strong>{{ $laporan->alamat_lokasi }}</strong>
                                    </a>
                                    <div style="font-size: 0.75rem; color: var(--slate-600); margin-top: 0.125rem;">{{ $laporan->desa->nama_desa ?? 'Lokasi Tidak Terdata' }}</div>
                                </td>
                                @php
                                    // Laporan yang penanganannya sudah selesai tidak boleh diubah lagi.
                                    $canUpdate = $laporan->status_penanganan !== 'Selesai';
                                    $verifikasiClass = match ($laporan->status_verifikasi) {
                                        'Disetujui' => 'badge--success',
                                        'Ditolak' => 'badge--danger',
                                        default => 'badge--warning',
                                    };
                                @endphp
                                <td class="cell-status">
                                    <span class="badge {{ $verifikasiClass }}">{{ $laporan->status_verifikasi }}</span>
                                    @if ($laporan->status_penanganan === 'Selesai')
                                        <span class="badge badge--success" style="margin-left: 0.25rem;">Selesai</span>
                                    @endif
                                </td>
                                <td class="cell-update">
                                    <a href="{{ route('laporan.saya.detail', $laporan->id_laporan) }}" class="btn btn--outline btn--sm update-btn" style="margin-right: 0.35rem;">
                                        <i class="fa-solid fa-circle-info"></i> Detail
                                    </a>
                                    @if ($canUpdate)
                                        <a href="{{ route('laporan.update.show', $laporan->id_laporan) }}" class="btn btn--outline btn--sm update-btn"><i class="fa-solid fa-pencil"></i> Update</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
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

    <!-- Data laporan milik akun yang sedang login (sudah difilter di controller) -->
    @php
        $laporanSayaData = $laporans->map(function ($laporan) {
            // Laporan yang penanganannya sudah selesai tidak boleh diubah lagi.
            $canUpdate = $laporan->status_penanganan !== 'Selesai';

            return [
                'id' => $laporan->id_laporan,
                'jenisBencana' => $laporan->jenisBencana->nama_bencana ?? 'Tidak Diketahui',
                'lokasi' => $laporan->alamat_lokasi,
                'desa' => $laporan->desa->nama_desa ?? 'Lokasi Tidak Terdata',
                'statusVerifikasi' => $laporan->status_verifikasi,
                'statusPenanganan' => $laporan->status_penanganan,
                'canUpdate' => $canUpdate,
                'detailUrl' => route('laporan.saya.detail', $laporan->id_laporan),
                'updateUrl' => $canUpdate
                    ? route('laporan.update.show', $laporan->id_laporan)
                    : null,
            ];
        })->values();
    @endphp
    <script>
        window.laporanSayaData = @json($laporanSayaData);
    </script>
    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/laporan-saya.js') }}"></script>
</body>
</html>