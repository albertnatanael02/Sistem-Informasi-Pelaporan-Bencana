
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIPB</title>

    <link rel="stylesheet" href="{{ asset('assets/css/petugas.css') }}">
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h1 class="logo">SIPB</h1>

        <p class="menu-title">MENU PETUGAS</p>

        <nav class="menu">

            <a href="{{ route('petugas.dashboard') }}"
               class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                Dashboard Utama
            </a>

            <a href="{{ route('petugas.verifikasi') }}"
               class="{{ request()->routeIs('petugas.verifikasi*') ? 'active' : '' }}">
                Verifikasi Laporan
            </a>

            <a href="{{ route('petugas.penanganan') }}"
               class="{{ request()->routeIs('petugas.penanganan*') ? 'active' : '' }}">
                Status Penanganan
            </a>

            <a href="{{ route('petugas.koordinasi') }}"
               class="{{ request()->routeIs('petugas.koordinasi*') ? 'active' : '' }}">
                Koordinasi
            </a>

            <a href="{{ route('petugas.pengumuman') }}"
               class="{{ request()->routeIs('petugas.pengumuman*') ? 'active' : '' }}">
                Pengumuman Darurat
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </aside>

    <!-- Main Content -->
    <main class="content">

        <!-- Header -->
        <header class="header">
            <h2>Dashboard Petugas</h2>

            <p>
                Selamat datang,
                <strong>{{ $petugas->nama_petugas }}</strong>
                di Sistem Informasi Pelaporan Bencana.
            </p>

            <div class="region">
                <strong>Wilayah Tugas:</strong>

                {{ $wilayah?->nama_desa ?? 'Belum tersedia' }},
                {{ $wilayah?->kecamatan?->nama_kecamatan ?? 'Kecamatan belum tersedia' }},
                {{ $wilayah?->kecamatan?->kabupatenKota?->nama_kabupaten_kota ?? 'Kabupaten belum tersedia' }}
            </div>
        </header>

        <!-- Statistik -->
        <section class="stats">

            <div class="card">
                <p>Menunggu Verifikasi</p>
                <h3 class="orange">{{ $stats['menunggu'] }}</h3>
            </div>

            <div class="card">
                <p>Sedang Ditangani</p>
                <h3 class="blue">{{ $stats['diproses'] }}</h3>
            </div>

            <div class="card">
                <p>Selesai Bulan Ini</p>
                <h3 class="green">{{ $stats['selesai'] }}</h3>
            </div>

            <div class="card">
                <p>Peringatan Aktif</p>
                <h3 class="red">{{ $stats['darurat'] }}</h3>
            </div>

        </section>

        <!-- Peringatan Darurat -->
        <section class="alert">
            <h3>Peringatan Darurat</h3>

            <p class="alert-title">
                Keracunan MBG - SDN Lengkong 01
            </p>

            <p>
                Koordinasi dengan Puskesmas Bojongsoang dan BPBD.
                Distribusi MBG dihentikan sementara.
            </p>
        </section>

        <!-- Tabel Laporan -->
        <section class="table-box">

            <h3>Laporan Terbaru</h3>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Laporan</th>
                            <th>Judul</th>
                            <th>Jenis Bencana</th>
                            <th>Tingkat</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporan as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->tingkat }}</td>
                                <td>{{ $item->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</div>

</body>
</html>
