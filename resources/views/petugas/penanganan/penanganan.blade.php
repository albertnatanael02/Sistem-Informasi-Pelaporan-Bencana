<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Penanganan Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f6fa;
        }

        h1 {
            color: #222;
        }

        a {
            text-decoration: none;
            color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e5e7eb;
        }

        .kosong {
            text-align: center;
            padding: 25px;
        }
    </style>
</head>
<body>

    
    <h1>Status Penanganan Laporan</h1>

    <a href="{{ route('petugas.dashboard') }}">Kembali ke Dashboard</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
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
            @forelse ($laporan as $item)
                <tr>
                    <td>{{ $item->kode_unik }}</td>
                    <td>{{ $item->judul_laporan }}</td>
                    <td>{{ $item->alamat_lokasi }}</td>
                    <td>{{ $item->tingkat_keparahan }}</td>
                    <td>{{ $item->status_penanganan }}</td>

                    <td>
                        @if ($item->status_penanganan !== 'Selesai')
                            <form
                                method="POST"
                                action="{{ route('petugas.penanganan.update', $item->id_laporan) }}"
                            >
                                @csrf

                                <select name="status_penanganan" required>
                                    @if ($item->status_penanganan === 'Belum Ditangani')
                                        <option value="Sedang Ditangani">
                                            Sedang Ditangani
                                        </option>
                                    @elseif ($item->status_penanganan === 'Sedang Ditangani')
                                        <option value="Selesai">
                                            Selesai
                                        </option>
                                    @endif
                                </select>

                                <br><br>

                                <textarea
                                    name="keterangan"
                                    placeholder="Catatan tindakan penanganan..."
                                    rows="3"
                                    required
                                ></textarea>

                                <br><br>

                                <button type="submit">
                                    Perbarui Status
                                </button>
                            </form>
                        @else
                            <span>Penanganan selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Belum ada laporan yang perlu ditangani.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>


</body>
</html>
