
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIPB</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white p-6">

        <h1 class="text-2xl font-bold mb-10">SIPB</h1>

        <p class="text-gray-400 text-xs mb-3">MENU PETUGAS</p>

        <nav class="space-y-3">

            <a href="{{ route('petugas.dashboard') }}"
            class="block p-3 rounded-lg
            {{ request()->routeIs('petugas.dashboard') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">
                Dashboard Utama
            </a>

            <a href="{{ route('petugas.verifikasi') }}"
            class="block p-3 rounded-lg
            {{ request()->routeIs('petugas.verifikasi') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">
                Verifikasi Laporan
            </a>

            <a href="{{ route('petugas.penanganan') }}"
            class="block p-3 rounded-lg
            {{ request()->routeIs('petugas.penanganan') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">
                Status Penanganan
            </a>

            <a href="{{ route('petugas.koordinasi') }}"
            class="block p-3 rounded-lg
            {{ request()->routeIs('petugas.koordinasi') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">
                Koordinasi
            </a>

            <a href="{{ route('petugas.pengumuman') }}"
            class="block p-3 rounded-lg
            {{ request()->routeIs('petugas.pengumuman') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">
                Pengumuman Darurat
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-10">
            @csrf
            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 p-3 rounded-lg">
                Logout
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">

        
        
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                Dashboard Petugas
            </h2>

            <p class="text-gray-500 mt-2">
                Selamat datang,
                <span class="font-semibold text-blue-600">
                    {{ $petugas->nama_petugas }}
                </span>
                di Sistem Informasi Pelaporan Bencana.
            </p>

            <div class="mt-3 text-sm text-gray-600">
                <span class="font-semibold">Wilayah Tugas:</span>

                {{ $wilayah?->nama_desa ?? 'Belum tersedia' }},

                {{ $wilayah?->kecamatan?->nama_kecamatan ?? 'Kecamatan belum tersedia' }},

                {{ $wilayah?->kecamatan?->kabupatenKota?->nama_kabupaten_kota ?? 'Kabupaten belum tersedia' }}
            </div>
        </div>



        <!-- Statistik -->
        <div class="grid grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Menunggu Verifikasi</p>
                <h3 class="text-3xl font-bold text-orange-500">
                    {{ $stats['menunggu'] }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Sedang Ditangani</p>
                <h3 class="text-3xl font-bold text-blue-600">
                    {{ $stats['diproses'] }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Selesai Bulan Ini</p>
                <h3 class="text-3xl font-bold text-green-600">
                    {{ $stats['selesai'] }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Peringatan Aktif</p>
                <h3 class="text-3xl font-bold text-red-600">
                    {{ $stats['darurat'] }}
                </h3>
            </div>

        </div>

        <!-- Peringatan Darurat -->
        <div class="bg-red-50 border border-red-200 p-5 rounded-xl mb-8">

            <h3 class="font-bold text-red-700 text-lg mb-2">
                Peringatan Darurat
            </h3>

            <p class="font-semibold text-gray-800">
                Keracunan MBG - SDN Lengkong 01
            </p>

            <p class="text-gray-600 text-sm mt-1">
                Koordinasi dengan Puskesmas Bojongsoang dan BPBD.
                Distribusi MBG dihentikan sementara.
            </p>

        </div>

        <!-- Tabel Laporan -->
        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-xl font-bold mb-5">
                Laporan Terbaru
            </h3>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Kode Laporan</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Jenis Bencana</th>
                            <th class="p-3">Tingkat</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                                            
                    @foreach ($laporan as $item)
                        <tr class="border-b">
                            <td class="p-3">
                                {{ $item->kode }}
                            </td>

                            <td class="p-3">
                                {{ $item->judul }}
                            </td>

                            <td class="p-3">
                                {{ $item->jenis }}
                            </td>

                            <td class="p-3">
                                {{ $item->tingkat }}
                            </td>

                            <td class="p-3">
                                {{ $item->status }}
                            </td>
                        </tr>
                    @endforeach


                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
