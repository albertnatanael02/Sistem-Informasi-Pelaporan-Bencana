<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Laporan - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/buat-laporan.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/update-laporan.css') }}">
    <style>
        .form-control[readonly],
        .form-control[disabled] {
            background-color: #f1f5f9;
            cursor: not-allowed;
        }
        textarea[readonly],
        textarea[disabled] {
            background-color: #f1f5f9;
            cursor: not-allowed;
            resize: none;
        }
    </style>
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
                        <button class="btn btn--outline btn--sm dropdown-toggle" onclick="toggleDropdown(event)">
                            <i class="fa-solid fa-user"></i> {{ Auth::guard('masyarakat')->user()->nama_masyarakat ?? Auth::guard('masyarakat')->user()->username }} <i class="fa-solid fa-chevron-down" style="margin-left: 0.25rem;"></i>
                        </button>
                        <div class="dropdown-menu" id="accountDropdown">
                            <a href="{{ route('profil.index') }}" class="dropdown-item">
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

    @if($errors->any())
        <div id="laporan-errors" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p class="laporan-berhasil {{ session('success') ? 'is-visible' : '' }}">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') ?? '' }}
    </p>

    <div class="form-card">
        <div class="form-card__header">
            <h1 class="form-card__title"><i class="fa-solid fa-pen-to-square text-red-dark"></i> Update Laporan Bencana</h1>
            <p class="form-card__subtitle">Perbarui informasi laporan bencana Anda.</p>
        </div>

        <!-- Status verifikasi saat ini -->
        <div class="status-info">
            <div class="status-info__row">
                <span class="status-info__label">Status Verifikasi Saat Ini</span>
                <span class="status-info__badge">{{ $laporan->status_verifikasi }}</span>
            </div>
            <p class="status-info__note">
                <i class="fa-solid fa-circle-info"></i>
                Setiap perubahan yang Anda simpan akan mengembalikan status laporan menjadi
                <strong>Menunggu Verifikasi</strong> agar petugas memverifikasi ulang.
            </p>
        </div>

        <form id="form-laporan" action="{{ route('laporan.update', $laporan->id_laporan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Identitas Pelapor -->
            <div class="form-group">
                <label class="form-label" for="nama">Nama Lengkap Pelapor</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama lengkap..." value="{{ old('nama', $laporan->masyarakat->nama_masyarakat ?? '') }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label" for="nik">NIK</label>
                <input type="text" id="nik" name="nik" class="form-control" placeholder="16 digit NIK..." maxlength="16" value="{{ old('nik', $laporan->masyarakat->nik ?? '') }}" disabled>
            </div>

            <!-- Jenis Bencana -->
            <div class="form-group">
                <label class="form-label" for="jenis_bencana">Jenis Bencana / Kejadian</label>
                <input type="text" class="form-control" value="{{ $laporan->jenisBencana->nama_bencana ?? 'Tidak Diketahui' }}" disabled>
            </div>

            <!-- Wilayah Administratif -->
            <div class="form-group">
                <label class="form-label" for="provinsi_id">Provinsi</label>
                <input type="text" class="form-control" value="{{ $laporan->desa->kecamatan->kabupatenKota->provinsi->nama_provinsi ?? '-' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label" for="kabupaten_kota_id">Kabupaten / Kota</label>
                <input type="text" class="form-control" value="{{ $laporan->desa->kecamatan->kabupatenKota->nama_kabupaten_kota ?? '-' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label" for="kecamatan_id">Kecamatan</label>
                <input type="text" class="form-control" value="{{ $laporan->desa->kecamatan->nama_kecamatan ?? '-' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label" for="desa_id">Desa / Kelurahan</label>
                <input type="text" class="form-control" value="{{ $laporan->desa->nama_desa ?? '-' }}" disabled>
            </div>

            <!-- Alamat detail -->
            <div class="form-group">
                <label class="form-label" for="wilayah">Alamat Detail Kejadian</label>
                <input type="text" id="wilayah" name="wilayah" class="form-control" value="{{ $laporan->alamat_lokasi ?? '' }}" disabled>
            </div>

            <!-- Tingkat Keparahan (Ditetapkan Petugas) -->
            <div class="form-group">
                <label class="form-label" for="tingkat_keparahan">Tingkat Keparahan</label>
                <input type="text" id="tingkat_keparahan" class="form-control" value="{{ $laporan->tingkat_keparahan ?: 'Ditetapkan petugas saat verifikasi' }}" disabled>
            </div>

            <!-- Waktu Kejadian (Bisa Diedit) -->
            <div class="form-group">
                <label class="form-label" for="waktu_kejadian">Waktu Kejadian</label>
                @php
                    $waktuKejadianValue = '';
                    if ($laporan->tanggal_kejadian) {
                        $waktuKejadianValue = \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('Y-m-d')
                            . 'T'
                            . substr((string) $laporan->waktu_kejadian, 0, 5);
                    }
                @endphp
                <input type="datetime-local" id="waktu_kejadian" name="waktu_kejadian" class="form-control" required value="{{ old('waktu_kejadian', $waktuKejadianValue) }}">
            </div>

            <!-- Deskripsi Laporan (Bisa Diedit) -->
            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi &amp; Kronologi Kejadian</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Jelaskan secara ringkas situasi terkini..." required>{{ old('deskripsi', $laporan->deskripsi ?? '') }}</textarea>
            </div>

            <!-- Foto Bukti (Bisa Diperbarui) -->
            <div class="form-group" id="foto-group">
                <label class="form-label" for="foto_bukti">Foto Bukti Kejadian</label>

                @if ($laporan->fotoLaporan->isNotEmpty())
                    <p class="foto-current__label">Foto saat ini:</p>
                    <div class="foto-current__list">
                        @foreach ($laporan->fotoLaporan as $foto)
                            <a href="{{ asset($foto->url_foto) }}" target="_blank" rel="noopener" class="foto-current__item" title="{{ $foto->keterangan_foto ?: 'Lihat foto bukti' }}">
                                <img src="{{ asset($foto->url_foto) }}" alt="{{ $foto->keterangan_foto ?: 'Foto bukti laporan' }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="form-card__subtitle">Belum ada foto bukti yang diunggah.</p>
                @endif

                <input type="file" id="foto_bukti" name="foto_bukti" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                <p class="form-card__subtitle" style="margin-top: 0.25rem;">
                    Pilih foto baru untuk mengganti foto sebelumnya. Format didukung: JPG, JPEG, PNG, WEBP.
                    Ukuran maksimal: 10 MB. Kosongkan jika tidak ingin mengganti foto.
                </p>
                <span id="foto-error" class="error-text"></span>

                <div id="foto-preview-wrap" class="foto-preview-wrap hidden">
                    <p class="foto-current__label">Pratinjau foto baru:</p>
                    <img id="foto-preview" class="foto-preview" alt="Pratinjau foto baru">
                </div>
            </div>

            <!-- Tombol Submit -->
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn--danger btn--lg">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/update-laporan.js') }}"></script>
</body>
</html>