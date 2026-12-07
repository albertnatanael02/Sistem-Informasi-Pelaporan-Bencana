
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Laporan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 p-8">

    <div class="max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Verifikasi Laporan
        </h1>

            @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif
        <p class="text-slate-500 mb-6">
            Daftar laporan bencana yang menunggu verifikasi.
        </p>

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-200 text-slate-700">
                    <tr>
                        <th class="p-4">Kode Laporan</th>
                        <th class="p-4">Judul</th>
                        <th class="p-4">Tanggal Laporan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        <tr class="border-b hover:bg-slate-50">

                            <td class="p-4">
                                {{ $item->kode_unik }}
                            </td>

                            <td class="p-4">
                                {{ $item->judul_laporan }}
                            </td>

                            <td class="p-4">
                                {{ $item->tanggal_laporan }}
                            </td>

                            <td class="p-4">
                                <span class="bg-yellow-100 text-yellow-700
                                             px-3 py-1 rounded-full text-sm">
                                    {{ $item->status_verifikasi }}
                                </span>
                            </td>
                            <td class="p-4">
                                <a href="{{ route('petugas.verifikasi.detail', $item->id_laporan) }}"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="p-8 text-center text-slate-500">
                                Tidak ada laporan yang menunggu verifikasi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
