<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col fixed inset-y-0 left-0 z-50 border-r border-slate-800">
        <!-- Logo / Header Sidebar -->
        <div class="h-20 flex items-center px-6 gap-3 border-b border-slate-800">
            <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-red-900/50">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <span class="block font-extrabold text-white text-sm tracking-wide">SIPB Warga</span>
                <span class="block text-[11px] text-slate-400">Portal Pelaporan Bencana</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-3 text-[10px] font-bold tracking-wider text-slate-500 uppercase mb-2">Menu Utama</p>
            
            <a href="{{ route('masyarakat.dashboard') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-bold bg-red-600 text-white shadow-md shadow-red-900/30 transition">
                <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
            </a>
            <a href="{{ route('masyarakat.buat-laporan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-bullhorn w-5 text-amber-500"></i> Buat Laporan
            </a>
            <a href="{{ route('masyarakat.laporan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-file-lines w-5 text-blue-400"></i> Laporan Saya
            </a>
            <a href="{{ route('masyarakat.cek-status') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-magnifying-glass w-5 text-emerald-400"></i> Cek Status
            </a>
            <a href="{{ route('masyarakat.notifikasi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-bell w-5 text-purple-400"></i> Notifikasi
            </a>

            <p class="px-3 pt-6 text-[10px] font-bold tracking-wider text-slate-500 uppercase mb-2">Pengaturan</p>
            <a href="{{ route('masyarakat.profil') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-user-gear w-5 text-slate-400"></i> Profil Akun
            </a>
            <a href="{{ route('index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-semibold hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-globe w-5 text-slate-400"></i> Beranda Publik
            </a>
        </nav>

        <!-- Sidebar Footer / Logout -->
        <div class="p-4 border-t border-slate-800">
            <a href="{{ route('logout') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-xs font-bold text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
                <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar Sistem
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        
        <!-- Top Navbar -->
        <header class="h-20 bg-white border-b border-slate-200 px-8 flex justify-between items-center sticky top-0 z-45 shadow-xs">
            <div>
                <h1 class="text-base font-bold text-slate-900">Dashboard Warga</h1>
                <p class="text-xs text-slate-500">Selamat datang kembali, <strong>{{ $masyarakat->nama_masyarakat ?? session('name', 'Pengguna') }}</strong></p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('masyarakat.buat-laporan') }}" class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold shadow-md shadow-red-200 transition flex items-center gap-2">
                    <i class="fa-solid fa-bullhorn"></i> Laporkan Bencana
                </a>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-8 space-y-8">
            
            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan</p>
                        <h3 class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menunggu Verifikasi</p>
                        <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['menunggu'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Disetujui</p>
                        <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['disetujui'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Ditolak</p>
                        <h3 class="text-3xl font-extrabold text-red-600 mt-1">{{ $stats['ditolak'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>
            </div>

            <!-- Bagian Grid Utama -->
            <div class="grid lg:grid-cols-12 gap-8">
                <!-- Laporan Saya (Kiri) -->
                <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-5">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-red-600"></i> Laporan Saya Terkini 
                        </h2>
                        <a href="{{ route('masyarakat.laporan') }}" class="text-xs font-bold text-red-600 hover:underline">Lihat Semua</a>
                    </div>

                    @if($laporan_list->isEmpty())
                        <div class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-folder-open text-4xl mb-3"></i>
                            <p class="text-sm font-semibold">Belum ada laporan yang Anda buat.</p>
                            <a href="{{ route('masyarakat.buat-laporan') }}" class="inline-block mt-4 px-4 py-2 bg-red-600 text-white rounded-xl text-xs font-bold shadow-md shadow-red-200">Buat Laporan Sekarang</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 text-xs text-slate-400 uppercase bg-slate-50">
                                        <th class="py-3 px-3">Kode / Waktu</th>
                                        <th class="py-3 px-3">Bencana</th>
                                        <th class="py-3 px-3">Lokasi</th>
                                        <th class="py-3 px-3">Status Verifikasi</th>
                                        <th class="py-3 px-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($laporan_list as $lap)
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="py-3.5 px-3">
                                                <span class="font-bold text-slate-900 block text-xs">{{ $lap->kode_unik }}</span>
                                                <span class="text-[11px] text-slate-400">{{ $lap->tanggal_laporan }}</span>
                                            </td>
                                            <td class="py-3.5 px-3 font-semibold text-slate-800">{{ $lap->nama_bencana ?? optional($lap->jenisBencana)->nama_bencana }}</td>
                                            <td class="py-3.5 px-3 text-xs text-slate-600">{{ $lap->nama_desa ?? optional($lap->desaWilayah)->nama_desa }}</td>
                                            <td class="py-3.5 px-3">
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold 
                                                    {{ $lap->status_verifikasi == 'Disetujui' ? 'bg-emerald-100 text-emerald-800' : ($lap->status_verifikasi == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                                    {{ $lap->status_verifikasi }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-3 text-right">
                                                <a href="{{ route('masyarakat.detail-laporan', ['id' => $lap->id_laporan]) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Notifikasi (Kanan) -->
                <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-5">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-bell text-amber-600"></i> Notifikasi
                        </h2>
                        <a href="{{ route('masyarakat.notifikasi') }}" class="text-xs font-bold text-red-600 hover:underline">Semua</a>
                    </div>

                    @if($notif_list->isEmpty())
                        <p class="text-xs text-slate-400 text-center py-6">Tidak ada notifikasi baru.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($notif_list as $notif)
                                <div class="p-3.5 rounded-xl border {{ $notif->status_dibaca ? 'bg-slate-50 border-slate-200' : 'bg-amber-50/50 border-amber-200' }}">
                                    <div class="flex justify-between items-start mb-1">
                                        <h4 class="font-bold text-xs text-slate-900">{{ $notif->judul_notifikasi }}</h4>
                                        <span class="text-[10px] text-slate-400">{{ $notif->tanggal_notifikasi }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600">{{ $notif->isi_notifikasi }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </main>
    </div>

</body>
</html>
