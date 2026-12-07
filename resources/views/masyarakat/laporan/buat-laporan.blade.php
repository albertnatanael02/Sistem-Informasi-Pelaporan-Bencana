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

@if(session('success'))
        <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem;">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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

                <!-- Jenis Bencana -->
                <div class="form-group">
                    <label class="form-label" for="jenis_bencana">Jenis Bencana / Kejadian</label>
                    <select id="jenis_bencana" name="jenis_bencana" class="form-control" required>
                        <option value="">-- Pilih Jenis Bencana --</option>
                        <option value="Banjir">Banjir</option>
                        <option value="Tanah Longsor">Tanah Longsor</option>
                        <option value="Gempa Bumi">Gempa Bumi</option>
                        <option value="Angin Puting Beliung">Angin Puting Beliung</option>
                        <option value="Keracunan MBG">Keracunan Makan Bergizi Gratis (MBG)</option>
                        <option value="Kebakaran">Kebakaran</option>
                        <option value="Wabah Penyakit">Wabah Penyakit</option>
                        <option value="Konflik Sosial">Konflik Sosial</option>
                    </select>
                </div>

                <!-- Form Dinamis MBG (Sekolah) -->
                <div id="mbg-school-group" class="form-group hidden">
                    <label class="form-label" for="sekolah">Sekolah Terkait (Kasus MBG)</label>
                    <select id="sekolah" name="sekolah_id" class="form-control">
                        <option value="">-- Pilih Sekolah --</option>
                        <option value="1">SDN Lengkong 01 - Kec. Bojongsoang</option>
                        <option value="2">SMPN 1 Dayeuhkolot - Kab. Bandung</option>
                        <option value="3">SDN Cisalak 01 - Cimahi</option>
                        <option value="4">SMPN 5 Kota Bandung</option>
                    </select>
                </div>

                <!-- Wilayah / Lokasi Kejadian -->
                <div class="form-group">
                    <label class="form-label" for="wilayah">Wilayah / Lokasi Kejadian</label>
                    <input type="text" id="wilayah" name="wilayah" class="form-control" placeholder="Contoh: Kp. Cikopo, Desa Citeureup, Kec. Dayeuhkolot" required>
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
                    <input type="file" id="foto_bukti" name="foto_bukti" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                    <p class="form-card__subtitle" style="margin-top: 0.25rem;">Format didukung: JPG, JPEG, PNG. Ukuran maksimal: 5 MB.</p>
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

    <!-- Script JS -->
    <script src="{{ asset('assets/js/masyarakat/buat-laporan.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>