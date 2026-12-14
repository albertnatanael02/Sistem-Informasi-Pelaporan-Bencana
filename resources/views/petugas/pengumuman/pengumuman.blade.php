
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Darurat - SIPB</title>

    <link rel="stylesheet" href="{{ asset('assets/css/petugas.css') }}">
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    @include('petugas.partials.sidebar')

    <!-- Konten Utama -->
    <main class="content">

        <!-- Header -->
        <header class="header">
            <h2>Pengumuman Darurat</h2>

            <p>
                Buat dan kelola pengumuman informasi bencana di wilayah tugas Anda.
            </p>
        </header>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan Error -->
        @if($errors->any())
            <div class="message error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Pengumuman -->
        <section class="form-box">

            <h3>Buat Pengumuman Baru</h3>

            <form action="{{ route('petugas.pengumuman.store') }}"
                  method="POST"
                  class="announcement-form">

                @csrf

                <div class="form-group">
                    <label>Judul Pengumuman</label>

                    <input type="text"
                           name="judul_pengumuman"
                           value="{{ old('judul_pengumuman') }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Peringatan Banjir Desa Andir">
                </div>

                <div class="form-group">
                    <label>Isi Pengumuman</label>

                    <textarea name="isi_pengumuman"
                              rows="5"
                              required
                              placeholder="Tuliskan informasi atau imbauan kepada masyarakat...">{{ old('isi_pengumuman') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Hubungkan dengan Laporan (Opsional)</label>

                    <select name="id_laporan">
                        <option value="">Tanpa laporan terkait</option>

                        @foreach($daftarLaporan as $laporan)
                            <option value="{{ $laporan->id_laporan }}"
                                {{ old('id_laporan') == $laporan->id_laporan ? 'selected' : '' }}>
                                {{ $laporan->kode_unik }} - {{ $laporan->judul_laporan }}
                            </option>
                        @endforeach
                    </select>

                    <p class="form-note">
                        Hubungan laporan dapat dipilih jika tersedia.
                    </p>
                </div>

                <button type="submit" class="save-button">
                    Terbitkan Pengumuman
                </button>

            </form>

        </section>

        <!-- Riwayat Pengumuman -->
        <section class="announcement-list">

            <h3>Riwayat Pengumuman</h3>

            @forelse($pengumuman as $item)

                <article class="announcement-card">

                    <div class="announcement-head">

                        <div>
                            <h4>{{ $item->judul_pengumuman }}</h4>

                            <p class="announcement-date">
                                {{ $item->tanggal_terbit }}
                                ·
                                {{ $item->waktu_terbit }}
                            </p>
                        </div>

                        @if($item->status_aktif)
                            <span class="announcement-status active-status">
                                Aktif
                            </span>
                        @else
                            <span class="announcement-status inactive-status">
                                Nonaktif
                            </span>
                        @endif

                    </div>

                    <p class="announcement-content">{{ $item->isi_pengumuman }}</p>

                    @if($item->kode_unik)
                        <p class="announcement-report">
                            Laporan terkait: {{ $item->kode_unik }}
                        </p>
                    @endif

                    <form action="{{ route('petugas.pengumuman.toggle', $item->id_pengumuman) }}"
                          method="POST"
                          class="toggle-form">

                        @csrf

                        @if($item->status_aktif)
                            <button type="submit" class="deactivate-button">
                                Nonaktifkan
                            </button>
                        @else
                            <button type="submit" class="activate-button">
                                Aktifkan Kembali
                            </button>
                        @endif

                    </form>

                </article>

            @empty

                <p class="empty">
                    Belum ada pengumuman di wilayah tugas Anda.
                </p>

            @endforelse

        </section>

    </main>

</div>

</body>
</html>
