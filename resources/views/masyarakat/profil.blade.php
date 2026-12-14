<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/buat-laporan.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/profil.css') }}">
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

    <!-- Notifikasi berhasil -->
    <p class="laporan-berhasil {{ session('success') ? 'is-visible' : '' }}">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') ?? '' }}
    </p>

    @if($errors->any())
        <div id="laporan-errors" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main class="container" style="max-width: 800px; padding: 2rem; margin-top: 2rem;">
        <h1 style="margin-bottom: 1.5rem;"><i class="fa-solid fa-id-card"></i> Profil Masyarakat</h1>

        @php
            $currentProvinsiId = $masyarakat->desa?->kecamatan?->kabupatenKota?->provinsi?->id_provinsi;
            $currentKabupatenId = $masyarakat->desa?->kecamatan?->kabupatenKota?->id_kabupaten_kota;
            $currentKecamatanId = $masyarakat->desa?->kecamatan?->id_kecamatan;
            $currentDesaId = $masyarakat->id_desa;

            $selectedProvinsi = old('provinsi_id', $currentProvinsiId);
            $selectedKabupaten = old('kabupaten_kota_id', $currentKabupatenId);
            $selectedKecamatan = old('kecamatan_id', $currentKecamatanId);
            $selectedDesa = old('id_desa', $currentDesaId);
        @endphp

        <form id="form-profil" action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card" style="background: #fff; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="form-group">
                    <label class="form-label" for="nama_masyarakat">Nama Lengkap</label>
                    <input type="text" id="nama_masyarakat" name="nama_masyarakat" class="form-control" value="{{ old('nama_masyarakat', $masyarakat->nama_masyarakat ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" class="form-control" value="{{ old('nik', $masyarakat->nik ?? '') }}" maxlength="16" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $masyarakat->username ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $masyarakat->no_hp ?? '') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="provinsi_id">Provinsi</label>
                    <select id="provinsi_id" name="provinsi_id" class="form-control" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id_provinsi }}" {{ (string) $selectedProvinsi === (string) $provinsi->id_provinsi ? 'selected' : '' }}>
                                {{ $provinsi->nama_provinsi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kabupaten_kota_id">Kabupaten / Kota</label>
                    <select id="kabupaten_kota_id" name="kabupaten_kota_id" class="form-control" required disabled>
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-control" required disabled>
                        <option value="">-- Pilih Kecamatan --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="id_desa">Desa / Kelurahan</label>
                    <select id="id_desa" name="id_desa" class="form-control" required disabled>
                        <option value="">-- Pilih Desa/Kelurahan --</option>
                    </select>
                    <small class="field-hint">Desa ini digunakan untuk menerima pengumuman/peringatan sesuai domisili Anda.</small>
                </div>
            </div>

            <h3 style="margin-top: 2rem; margin-bottom: 1rem;">Ganti Kata Sandi</h3>

            <div class="form-card" style="background: #fff; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" class="form-control" minlength="8" placeholder="Minimal 8 karakter, kosongkan jika tidak ingin mengganti">
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn--danger btn--lg">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </main>

    <!-- Script JS -->
    <script>
        window.wilayahSelectConfig = {
            provinsi: 'provinsi_id',
            kabupaten: 'kabupaten_kota_id',
            kecamatan: 'kecamatan_id',
            desa: 'id_desa',
            kabupatenUrl: @json(route('wilayah.kabupaten', ['provinsi' => '__ID__'])),
            kecamatanUrl: @json(route('wilayah.kecamatan', ['kabupaten' => '__ID__'])),
            desaUrl: @json(route('wilayah.desa', ['kecamatan' => '__ID__'])),
            selected: {
                kabupaten: @json((string) $selectedKabupaten),
                kecamatan: @json((string) $selectedKecamatan),
                desa: @json((string) $selectedDesa),
            }
        };
    </script>
    <script src="{{ asset('assets/js/wilayah-select.js') }}"></script>
    <script src="{{ asset('assets/js/masyarakat/profil.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>