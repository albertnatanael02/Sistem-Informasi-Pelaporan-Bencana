
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koordinasi Eksternal - SIPB</title>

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
            <h2>Koordinasi Eksternal</h2>

            <p>
                Catat koordinasi dengan instansi terkait dalam penanganan bencana.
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

        <!-- Form Tambah Koordinasi -->
        <section class="form-box">

            <h3>Tambah Koordinasi</h3>

            @if($laporan->isEmpty())

                <div class="message warning">
                    Belum ada penanganan aktif yang dapat dikoordinasikan.
                </div>

            @else

                <form action="{{ route('petugas.koordinasi.store') }}"
                      method="POST"
                      class="coord-form">

                    @csrf

                    <div class="form-group">
                        <label>Laporan yang Ditangani</label>

                        <select name="id_penanganan" required>
                            <option value="">-- Pilih Laporan --</option>

                            @foreach($laporan as $item)
                                <option value="{{ $item->id_penanganan }}"
                                    {{ old('id_penanganan') == $item->id_penanganan ? 'selected' : '' }}>
                                    {{ $item->kode_unik }} - {{ $item->judul_laporan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Instansi</label>

                        <input type="text"
                               name="nama_instansi"
                               value="{{ old('nama_instansi') }}"
                               placeholder="Contoh: BPBD Kabupaten Bandung"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Peran Bantuan</label>

                        <textarea name="peran_bantuan"
                                  rows="3"
                                  required
                                  placeholder="Jelaskan bantuan atau peran instansi...">{{ old('peran_bantuan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Koordinasi</label>

                        <input type="date"
                               name="tanggal_koordinasi"
                               value="{{ old('tanggal_koordinasi', date('Y-m-d')) }}"
                               required>
                    </div>

                    <button type="submit" class="save-button">
                        Simpan Koordinasi
                    </button>

                </form>

            @endif

        </section>

        <!-- Riwayat Koordinasi -->
        <section class="table-box">

            <h3>Riwayat Koordinasi</h3>

            <div class="table-scroll">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Laporan</th>
                            <th>Instansi</th>
                            <th>Peran Bantuan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($koordinasi as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $item->kode_unik }}</td>

                                <td>{{ $item->nama_instansi }}</td>

                                <td>{{ $item->peran_bantuan }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_koordinasi)->format('d-m-Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada riwayat koordinasi.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
