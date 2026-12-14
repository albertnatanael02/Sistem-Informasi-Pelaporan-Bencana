
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Penanganan Laporan - SIPB</title>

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
            <h2>Status Penanganan Laporan</h2>
            <p>
                Pantau dan perbarui proses penanganan laporan bencana.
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

        <!-- Tabel Penanganan -->
        <section class="table-box">

            <h3>Daftar Laporan Penanganan</h3>

            <div class="table-scroll">

                <table>
                    <thead>
                        <tr>
                            <th>Kode Laporan</th>
                            <th>Judul Laporan</th>
                            <th>Lokasi</th>
                            <th>Keparahan</th>
                            <th>Status Penanganan</th>
                            <th>Perbarui Penanganan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($laporan as $item)
                            <tr>
                                <td>{{ $item->kode_unik }}</td>

                                <td>{{ $item->judul_laporan }}</td>

                                <td>{{ $item->alamat_lokasi }}</td>

                                <td>{{ $item->tingkat_keparahan }}</td>

                                <td>
                                    <span class="status">
                                        {{ $item->status_penanganan }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->status_penanganan !== 'Selesai')

                                        <form
                                            method="POST"
                                            action="{{ route('petugas.penanganan.update', $item->id_laporan) }}"
                                            class="update-form"
                                        >
                                            @csrf

                                            <select name="status_penanganan" required>
                                                @if($item->status_penanganan === 'Belum Ditangani')
                                                    <option value="Sedang Ditangani">
                                                        Sedang Ditangani
                                                    </option>
                                                @elseif($item->status_penanganan === 'Sedang Ditangani')
                                                    <option value="Selesai">
                                                        Selesai
                                                    </option>
                                                @endif
                                            </select>

                                            <textarea
                                                name="keterangan"
                                                placeholder="Catatan tindakan penanganan..."
                                                rows="3"
                                                required
                                            ></textarea>

                                            <button type="submit" class="save-button">
                                                Perbarui Status
                                            </button>
                                        </form>

                                    @else

                                        <span class="finished">
                                            Penanganan selesai
                                        </span>

                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada laporan yang perlu ditangani.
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
