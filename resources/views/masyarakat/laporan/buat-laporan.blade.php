<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Bencana - SIPB</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/masyarakat/buat-laporan.css') }}">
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

    <!-- Notifikasi berhasil (muncul setelah submit / redirect sukses) -->
    <p class="laporan-berhasil {{ session('success') ? 'is-visible' : '' }}">
        <i class="fa-solid fa-circle-check"></i> Laporan sedang di proses
    </p>

    @if($errors->any())
        <div id="laporan-errors" style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            @if($errors->has('duplikat'))
                <p class="laporan-duplikat" style="margin: 0; font-weight: bold;">{{ $errors->first('duplikat') }}</p>
            @else
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

        <div class="form-card">
            <div class="form-card__header">
                <h1 class="form-card__title"><i class="fa-solid fa-pen-to-square text-red-dark"></i> Buat Laporan Darurat</h1>
                <p class="form-card__subtitle">Laporkan kejadian bencana atau darurat secara akurat. Tanpa wajib akun.</p>
            </div>

            <form id="form-laporan" action="{{ route('laporan.submit') }}" method="POST" enctype="multipart/form-data">
              
                @csrf

                <!-- Identitas Pelapor -->
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap Pelapor</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda..." value="{{ Auth::guard('masyarakat')->user()->nama_masyarakat ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nik">Nomor Induk Kependudukan (NIK)</label>
                    <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda..." maxlength="16" value="{{ Auth::guard('masyarakat')->user()->nik ?? '' }}" required>
                    <span id="nik-error" class="error-text"></span>
                </div>

                <!-- Kategori Bencana -->
                <div class="form-group">
                    <label class="form-label" for="kategori_id">Kategori / Kelompok Bencana</label>
                    <select id="kategori_id" name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori Bencana --</option>
                        @foreach ($kategoriBencana as $kategori)
                            <option value="{{ $kategori->id_kategori }}" {{ old('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Pilih kategori/kelompok terlebih dahulu untuk menampilkan jenis bencana.</p>
                </div>

                <!-- Jenis Bencana (difilter berdasarkan kategori) -->
                <div class="form-group">
                    <label class="form-label" for="jenis_bencana">Jenis Bencana / Kejadian</label>
                    <select id="jenis_bencana" name="jenis_bencana" class="form-control" required disabled>
                        <option value="">-- Pilih Kategori Bencana terlebih dahulu --</option>
                    </select>
                </div>

                <!-- Form Dinamis MBG (Sekolah) -->
                <div id="mbg-school-group" class="form-group hidden">
                    <label class="form-label" for="sekolah">Sekolah Terkait (Kasus MBG)</label>
                    <select id="sekolah" name="sekolah_id" class="form-control">
                        <option value="">-- Pilih Sekolah --</option>
                        @foreach ($sekolahs as $sekolah)
                            <option value="{{ $sekolah->id_sekolah }}">{{ $sekolah->nama_sekolah }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Wilayah Administratif -->
                <div class="form-group">
                    <label class="form-label" for="provinsi_id">Provinsi</label>
                    <select id="provinsi_id" name="provinsi_id" class="form-control" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach ($provinsis as $provinsi)
                            <option value="{{ $provinsi->id_provinsi }}" {{ old('provinsi_id') == $provinsi->id_provinsi ? 'selected' : '' }}>
                                {{ $provinsi->nama_provinsi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kabupaten_kota_id">Kabupaten / Kota</label>
                    <select id="kabupaten_kota_id" name="kabupaten_kota_id" class="form-control" required>
                        <option value="">-- Pilih Provinsi terlebih dahulu --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="kecamatan_id">Kecamatan</label>
                    <select id="kecamatan_id" name="kecamatan_id" class="form-control" required>
                        <option value="">-- Pilih Kabupaten/Kota terlebih dahulu --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="desa_id">Desa / Kelurahan</label>
                    <select id="desa_id" name="desa_id" class="form-control" required>
                        <option value="">-- Pilih Kecamatan terlebih dahulu --</option>
                    </select>
                </div>

                <!-- Alamat detail -->
                <div class="form-group">
                    <label class="form-label" for="wilayah">Alamat Detail Kejadian</label>
                    <input type="text" id="wilayah" name="wilayah" class="form-control" placeholder="Contoh: Kp. Cikopo RT 02/RW 05, dekat jembatan" value="{{ old('wilayah') }}" required>
                </div>

                <!-- Tingkat Keparahan -->
                <div class="form-group">
                    <label class="form-label" for="tingkat_keparahan">Tingkat Keparahan</label>
                    <select id="tingkat_keparahan" name="tingkat_keparahan" class="form-control">
                        <option value="">-- Pilih (opsional) --</option>
                        <option value="Rendah" {{ old('tingkat_keparahan') === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="Sedang" {{ old('tingkat_keparahan', 'Sedang') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Tinggi" {{ old('tingkat_keparahan') === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>

                <!-- Waktu Kejadian -->
                <div class="form-group">
                    <label class="form-label" for="waktu_kejadian">Waktu Kejadian</label>
                    <input type="datetime-local" id="waktu_kejadian" name="waktu_kejadian" class="form-control" required>
                </div>

                <!-- Deskripsi Laporan -->
                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi &amp; Kronologi Kejadian</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Jelaskan secara ringkas situasi terkini dan kebutuhan darurat di lokasi..." required></textarea>
                </div>

                <!-- Unggah Foto Bukti -->
                <div class="form-group">
                    <label class="form-label" for="foto_bukti">Unggah Foto Bukti Kejadian</label>
                    <input type="file" id="foto_bukti" name="foto_bukti" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" required>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Format didukung: JPG, JPEG, PNG, WEBP. Ukuran maksimal: 10 MB.</p>
                    <span id="foto-error" class="error-text"></span>
                </div>

                <!-- Tombol Submit -->
                <div style="margin-top: 2rem;">
                    <button type="submit" class="btn btn--danger btn--lg">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Laporan Darurat
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        // Data kategori & jenis bencana untuk dropdown bertingkat.
        window.kategoriBencanaData = @json($kategoriBencanaData);
        window.oldKategoriId = @json(old('kategori_id'));
        window.oldJenisBencana = @json(old('jenis_bencana'));

        // URL endpoint dropdown wilayah bertingkat.
        window.wilayahRoutes = {
            kabupaten: @json(route('wilayah.kabupaten', ['provinsi' => '__ID__'])),
            kecamatan: @json(route('wilayah.kecamatan', ['kabupaten' => '__ID__'])),
            desa: @json(route('wilayah.desa', ['kecamatan' => '__ID__'])),
        };

        // Nilai lama agar pilihan wilayah tetap tersimpan saat validasi gagal.
        window.wilayahOld = {
            kabupaten: @json(old('kabupaten_kota_id')),
            kecamatan: @json(old('kecamatan_id')),
            desa: @json(old('desa_id')),
        };
    </script>
    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/buat-laporan.js') }}"></script>
</body>
</html>