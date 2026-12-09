<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/detail-laporan.css') }}">
</head>
<body>
    @php
        $tanggalKejadian = $laporan->tanggal_kejadian
            ? $laporan->tanggal_kejadian->locale('id')->translatedFormat('d F Y')
            : '-';
        $jamKejadian = $laporan->waktu_kejadian
            ? substr((string) $laporan->waktu_kejadian, 0, 5) . ' WIB'
            : '-';
        $tanggalLaporan = $laporan->tanggal_laporan
            ? $laporan->tanggal_laporan->locale('id')->translatedFormat('d F Y')
            : '-';
        $jamLaporan = $laporan->waktu_laporan
            ? substr((string) $laporan->waktu_laporan, 0, 5) . ' WIB'
            : '-';

        $verifikasiClass = match ($laporan->status_verifikasi) {
            'Disetujui' => 'badge--success',
            'Ditolak' => 'badge--danger',
            default => 'badge--warning',
        };

        $penangananClass = match ($laporan->status_penanganan) {
            'Selesai' => 'badge--success',
            'Sedang Ditangani' => 'badge--info',
            default => 'badge--neutral',
        };

        $desa = $laporan->desa;
        $kecamatan = $desa?->kecamatan;
        $kabupaten = $kecamatan?->kabupatenKota;
        $provinsi = $kabupaten?->provinsi;
        $namaKabupaten = $kabupaten
            ? (str_starts_with($kabupaten->nama_kabupaten_kota, (string) $kabupaten->jenis_wilayah)
                ? $kabupaten->nama_kabupaten_kota
                : $kabupaten->jenis_wilayah . ' ' . $kabupaten->nama_kabupaten_kota)
            : '-';

        $canUpdate = !in_array($laporan->status_penanganan, ['Selesai'], true);
        $hasPublicPage = $laporan->status_verifikasi === 'Disetujui'
            && in_array($laporan->status_penanganan, ['Sedang Ditangani', 'Selesai'], true);
    @endphp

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
                <a href="{{ route('riwayat.index') }}">Riwayat Kasus</a>
            </nav>

            <div class="navbar__actions">
                @if (Auth::guard('masyarakat')->check())
                    <div class="dropdown">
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

    <main class="detail-page">
        <a href="{{ route('laporan.saya') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Laporan Saya
        </a>

        @if (session('success'))
            <div class="alert alert--success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <section class="detail-hero">
            <div>
                <span class="report-code">{{ $laporan->kode_unik }}</span>
                <h1>{{ $laporan->judul_laporan ?: 'Detail Laporan Bencana' }}</h1>
                <p class="detail-hero__loc">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $laporan->alamat_lokasi ?: 'Lokasi tidak tercatat' }}
                </p>
                <p class="detail-hero__meta">
                    <i class="fa-regular fa-clock"></i>
                    Dilaporkan {{ $tanggalLaporan }} pukul {{ $jamLaporan }}
                </p>
            </div>

            <div class="detail-hero__status">
                <span class="badge {{ $verifikasiClass }}">
                    <i class="fa-solid fa-shield-halved"></i>
                    {{ $laporan->status_verifikasi }}
                </span>
                <span class="badge {{ $penangananClass }}">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    {{ $laporan->status_penanganan ?: 'Belum Ditangani' }}
                </span>
            </div>
        </section>

        @if ($laporan->status_verifikasi === 'Ditolak' && $laporan->verifikasiLaporan?->alasan_penolakan)
            <div class="alert alert--danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Alasan penolakan:</strong>
                    {{ $laporan->verifikasiLaporan->alasan_penolakan }}
                </div>
            </div>
        @endif

        <div class="detail-actions">
            @if ($canUpdate)
                <a href="{{ route('laporan.update.show', $laporan->id_laporan) }}" class="btn btn--danger btn--sm">
                    <i class="fa-solid fa-pencil"></i> Update Laporan
                </a>
            @endif

            @if ($hasPublicPage)
                <a href="{{ route('riwayat.detail', $laporan->id_laporan) }}" class="btn btn--outline btn--sm">
                    <i class="fa-solid fa-up-right-from-square"></i> Lihat Versi Publik
                </a>
            @endif
        </div>

        <div class="detail-grid">
            <section class="card">
                <h2 class="card__title"><i class="fa-solid fa-circle-info"></i> Informasi Kejadian</h2>

                <dl class="info-list">
                    <div class="info-list__item">
                        <dt>Kategori</dt>
                        <dd>{{ $laporan->jenisBencana?->kategori?->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Jenis Bencana</dt>
                        <dd>{{ $laporan->jenisBencana?->nama_bencana ?? 'Tidak Diketahui' }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Waktu Kejadian</dt>
                        <dd>{{ $tanggalKejadian }} pukul {{ $jamKejadian }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Tingkat Keparahan</dt>
                        <dd>
                            @if ($laporan->tingkat_keparahan)
                                <span class="severity severity--{{ $laporan->tingkat_keparahan }}">{{ $laporan->tingkat_keparahan }}</span>
                            @else
                                <span class="empty-text">Belum ditetapkan petugas</span>
                            @endif
                        </dd>
                    </div>
                    @if ($laporan->sekolah)
                        <div class="info-list__item">
                            <dt>Sekolah</dt>
                            <dd>{{ $laporan->sekolah->nama_sekolah }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="card">
                <h2 class="card__title"><i class="fa-solid fa-map-location-dot"></i> Lokasi Kejadian</h2>

                <dl class="info-list">
                    <div class="info-list__item">
                        <dt>Provinsi</dt>
                        <dd>{{ $provinsi?->nama_provinsi ?? '-' }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Kabupaten / Kota</dt>
                        <dd>{{ $namaKabupaten }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Kecamatan</dt>
                        <dd>{{ $kecamatan?->nama_kecamatan ?? '-' }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Desa / Kelurahan</dt>
                        <dd>{{ $desa?->nama_desa ?? '-' }}</dd>
                    </div>
                    <div class="info-list__item">
                        <dt>Alamat Detail</dt>
                        <dd>{{ $laporan->alamat_lokasi ?: '-' }}</dd>
                    </div>
                </dl>

                @if ($laporan->alamat_lokasi)
                    @php
                        $mapsQuery = $laporan->alamat_lokasi . ', ' . ($desa?->nama_desa ?? '') . ', ' . ($kecamatan?->nama_kecamatan ?? '') . ', ' . ($kabupaten?->nama_kabupaten_kota ?? '') . ', ' . ($provinsi?->nama_provinsi ?? '');
                    @endphp
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapsQuery) }}"
                       target="_blank"
                       rel="noopener"
                       class="map-button">
                        <i class="fa-solid fa-map-location-dot"></i> Buka di Google Maps
                    </a>
                @endif
            </section>
        </div>

        <section class="card">
            <h2 class="card__title"><i class="fa-solid fa-file-lines"></i> Deskripsi &amp; Kronologi</h2>
            <p class="report-description">{!! nl2br(e($laporan->deskripsi ?: 'Tidak ada deskripsi.')) !!}</p>
        </section>

        <section class="card">
            <h2 class="card__title"><i class="fa-solid fa-images"></i> Foto Bukti</h2>

            @if ($laporan->fotoLaporan->isNotEmpty())
                <div class="photo-grid">
                    @foreach ($laporan->fotoLaporan as $foto)
                        <a href="{{ asset($foto->url_foto) }}" target="_blank" rel="noopener" title="{{ $foto->keterangan_foto ?: 'Foto bukti laporan' }}">
                            <img src="{{ asset($foto->url_foto) }}" alt="{{ $foto->keterangan_foto ?: 'Foto bukti laporan' }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            @else
                <p class="empty-text">Belum ada foto bukti yang diunggah.</p>
            @endif
        </section>

        <section class="card">
            <h2 class="card__title"><i class="fa-solid fa-clock-rotate-left"></i> Progres Penanganan</h2>

            @if ($laporan->penanganan->isNotEmpty())
                <div class="timeline">
                    @foreach ($laporan->penanganan->sortByDesc('tanggal_mulai') as $penanganan)
                        @php
                            $penangananClass = match ($penanganan->status_penanganan) {
                                'Selesai' => 'badge--success',
                                'Sedang Ditangani' => 'badge--info',
                                default => 'badge--neutral',
                            };
                            $mulai = $penanganan->tanggal_mulai
                                ? $penanganan->tanggal_mulai->locale('id')->translatedFormat('d F Y')
                                : '-';
                            $jamMulai = $penanganan->waktu_mulai
                                ? substr((string) $penanganan->waktu_mulai, 0, 5)
                                : '';
                            $selesai = $penanganan->tanggal_selesai
                                ? $penanganan->tanggal_selesai->locale('id')->translatedFormat('d F Y')
                                : null;
                            $jamSelesai = $penanganan->waktu_selesai
                                ? substr((string) $penanganan->waktu_selesai, 0, 5)
                                : '';
                        @endphp

                        <div class="timeline-item">
                            <span class="timeline-item__dot"></span>
                            <div class="timeline-item__body">
                                <div class="timeline-item__head">
                                    <strong>{{ $penanganan->tindakan_penanganan ?: 'Tindakan penanganan' }}</strong>
                                    <span class="badge {{ $penangananClass }}">{{ $penanganan->status_penanganan ?: 'Diproses' }}</span>
                                </div>
                                <p class="timeline-item__meta">
                                    Mulai: {{ $mulai }}{{ $jamMulai ? ' pukul ' . $jamMulai : '' }}
                                    @if ($selesai)
                                        &middot; Selesai: {{ $selesai }}{{ $jamSelesai ? ' pukul ' . $jamSelesai : '' }}
                                    @endif
                                </p>
                                @if ($penanganan->keterangan)
                                    <p class="timeline-item__note">{{ $penanganan->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="empty-text">Belum ada catatan penanganan untuk laporan ini.</p>
            @endif
        </section>

        <div class="detail-footer-actions">
            <a href="{{ route('laporan.saya') }}" class="btn btn--outline btn--sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Laporan Saya
            </a>
        </div>
    </main>

    <script src="{{ asset('assets/js/detail-laporan.js') }}"></script>
</body>
</html>
