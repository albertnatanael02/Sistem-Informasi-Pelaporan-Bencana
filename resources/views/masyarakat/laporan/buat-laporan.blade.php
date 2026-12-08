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
                <a href="#" class="btn btn--outline btn--sm">
                    <i class="fa-solid fa-user"></i> test123
                </a>
            </div>
        </div>
    </header>

    <!-- FORM BUAT LAPORAN -->
    <section class="buat-laporan-section container">
        <div class="form-card">
            <div class="form-card__header">
                <h1 class="form-card__title"><i class="fa-solid fa-pen-to-square text-red-dark"></i> Buat Laporan Darurat</h1>
                <p class="form-card__subtitle">Laporkan kejadian bencana atau darurat secara akurat. Tanpa wajib akun.</p>
            </div>

            <form id="form-laporan" action="#" method="POST" enctype="multipart/form-data">
              
                @csrf

                <!-- Identitas Pelapor -->
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap Pelapor</label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda..." required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nik">Nomor Induk Kependudukan (NIK)</label>
                    <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK Anda..." maxlength="16" required>
                    <span id="nik-error" class="error-text"></span>
                </div>

                <!-- Jenis Bencana -->
                <div class="form-group">
                    <label class="form-label" for="jenis_bencana">Jenis Bencana / Kejadian</label>
                    <select id="jenis_bencana" name="jenis_bencana" class="form-control" required>
                        <option value="">-- Pilih Jenis Bencana --</option>
                        <option value="banjir">Banjir</option>
                        <option value="longsor">Tanah Longsor</option>
                        <option value="kebakaran">Kebakaran (Pemukiman / Hutan)</option>
                        <option value="pohon-tumbang">Pohon Tumbang</option>
                        <option value="keracunan-mbg">Keracunan Makan Bergizi Gratis (MBG)</option>
                        <option value="lainnya">Kejadian Darurat Lainnya</option>
                    </select>
                </div>

                <!-- Form Dinamis MBG (Sekolah) -->
                <div id="mbg-school-group" class="form-group hidden">
                    <label class="form-label" for="sekolah">Sekolah Terkait (Kasus MBG)</label>
                    <select id="sekolah" name="sekolah_id" class="form-control">
                        <option value="">-- Pilih Sekolah --</option>
                        <option value="sdn-lengkong-01">SDN Lengkong 01 - Kec. Bojongsoang</option>
                        <option value="smpn-1-dayeuhkolot">SMPN 1 Dayeuhkolot - Kab. Bandung</option>
                        <option value="sdn-cisalak-01">SDN Cisalak 01 - Cimahi</option>
                        <option value="smpn-5-bandung">SMPN 5 Kota Bandung</option>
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
</body>
</html>