
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - SIPB</title>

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
            <h2>Detail Laporan</h2>
            <p>Periksa informasi laporan sebelum melakukan verifikasi.</p>
        </header>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan Error -->
        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="message error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Informasi Laporan -->
        <section class="form-box">

            <h3>Informasi Laporan</h3>

            <div class="report-detail">

                <div class="detail-item">
                    <span>Kode Laporan</span>
                    <strong>{{ $laporan->kode_unik }}</strong>
                </div>

                <div class="detail-item">
                    <span>Judul Laporan</span>
                    <strong>{{ $laporan->judul_laporan }}</strong>
                </div>

                <div class="detail-item">
                    <span>Deskripsi</span>
                    <p>{{ $laporan->deskripsi }}</p>
                </div>

                <div class="detail-item">
                    <span>Alamat Lokasi</span>
                    <p>{{ $laporan->alamat_lokasi }}</p>
                </div>

                <div class="detail-item">
                    <span>Tanggal Kejadian</span>
                    <p>{{ $laporan->tanggal_kejadian }}</p>
                </div>

                <div class="detail-item">
                    <span>Waktu Kejadian</span>
                    <p>{{ $laporan->waktu_kejadian }}</p>
                </div>

                <div class="detail-item">
                    <span>Status Verifikasi</span>
                    <strong>{{ $laporan->status_verifikasi }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tingkat Keparahan</span>
                    <strong>
                        {{ $laporan->tingkat_keparahan ?: 'Belum ditetapkan (menunggu verifikasi petugas)' }}
                    </strong>
                </div>

            </div>

            @if($laporan->status_verifikasi === 'Menunggu Verifikasi')

                <div class="section-divider"></div>

                <h3>Tindakan Verifikasi</h3>

                <!-- Form Setujui -->
                <form action="{{ route('petugas.verifikasi.setujui', $laporan->id_laporan) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyetujui laporan ini?')"
                      class="verification-form">

                    @csrf

                    <div class="form-group">
                        <label for="tingkat_keparahan">
                            Tingkat Keparahan
                        </label>

                        <select name="tingkat_keparahan"
                                id="tingkat_keparahan"
                                required>

                            <option value="">-- Pilih Tingkat Keparahan --</option>

                            @foreach(['Rendah', 'Sedang', 'Tinggi'] as $tingkat)
                                <option value="{{ $tingkat }}"
                                    {{ old('tingkat_keparahan') === $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach

                        </select>

                        @error('tingkat_keparahan')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="approve-button">
                        Setujui Laporan
                    </button>

                </form>

                <!-- Form Tolak -->
                <form action="{{ route('petugas.verifikasi.tolak', $laporan->id_laporan) }}"
                      method="POST"
                      class="verification-form reject-form">

                    @csrf

                    <div class="form-group">
                        <label>Alasan Penolakan</label>

                        <textarea name="alasan_penolakan"
                                  rows="4"
                                  required
                                  placeholder="Tuliskan alasan penolakan laporan...">{{ old('alasan_penolakan') }}</textarea>

                        @error('alasan_penolakan')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menolak laporan ini?')"
                            class="reject-button">
                        Tolak Laporan
                    </button>

                </form>

            @else

                <div class="processed">
                    <strong>Laporan ini sudah diproses.</strong>
                    <p>Tindakan verifikasi tidak tersedia lagi.</p>
                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
