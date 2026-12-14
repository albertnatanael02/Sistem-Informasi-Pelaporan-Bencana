
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan</title>

    <link rel="stylesheet" href="{{ asset('assets/css/petugas.css') }}">
</head>

<body>

    <div class="layout">

        @include('petugas.partials.sidebar')

        <main class="content">

            <div class="header">
                <div>
                    <h1>Verifikasi Laporan</h1>
                    <p>Daftar laporan bencana yang menunggu verifikasi.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="message success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="message error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-box">

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Laporan</th>
                                <th>Judul</th>
                                <th>Tanggal Laporan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($laporan as $item)

                                <tr>
                                    <td>
                                        {{ $item->kode_unik }}
                                    </td>

                                    <td>
                                        {{ $item->judul_laporan }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_laporan }}
                                    </td>

                                    <td>
                                        <span class="status waiting">
                                            {{ $item->status_verifikasi }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('petugas.verifikasi.detail', $item->id_laporan) }}"
                                           class="detail-button">
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty">
                                        Tidak ada laporan yang menunggu verifikasi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

        </main>

    </div>

</body>
</html>
