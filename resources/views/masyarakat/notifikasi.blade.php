<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="{{ route('index') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Notifikasi</span>
                    <span class="block text-xs text-slate-500">Sistem Informasi Pelaporan Bencana</span>
                </div>
            </a>
            <div class="flex gap-3 text-sm font-semibold text-slate-600">
                <a href="{{ route('index') }}" class="hover:text-red-600">Beranda</a>
                <a href="{{ route('masyarakat.dashboard') }}" class="hover:text-red-600">Dashboard</a>
                <a href="{{ route('masyarakat.laporan') }}" class="hover:text-red-600">Laporan Saya</a>
                <a href="{{ route('masyarakat.buat-laporan') }}" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Laporkan
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-bell text-amber-600"></i> Riwayat Notifikasi
            </h1>
            <p class="text-xs text-slate-500 mb-6">Anda memiliki <strong>{{ $unread_count ?? 0 }} </strong>notifikasi belum dibaca.</p>

            @if($notifikasi_list->isEmpty())
                <div class="text-center py-16">
                    <i class="fa-solid fa-bell-slash text-4xl text-slate-300 mb-4"></i>
                    <h3 class="text-lg font-bold text-slate-600 mb-2">Tidak Ada Notifikasi</h3>
                    <p class="text-slate-400 text-sm">Notifikasi tentang laporan Anda akan muncul di sini.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($notifikasi_list as $notif)
                        <div class="p-4 rounded-xl border {{ $notif->status_dibaca ? 'bg-slate-50 border-slate-200' : 'bg-amber-50 border-amber-200' }}" id="notif-{{ $notif->id_notifikasi }}">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-sm text-slate-900">{{ $notif->judul_notifikasi }}</h3>
                                <span class="text-xs text-slate-400">{{ $notif->tanggal_notifikasi }} - {{ $notif->waktu_kirim }}</span>
                            </div>
                            <p class="text-sm text-slate-700">{{ $notif->isi_notifikasi }}</p>
                            @if($notif->kode_unik)
                                <a href="{{ route('masyarakat.detail-laporan', ['id' => $notif->id_laporan]) }}" class="text-xs text-red-600 hover:underline block mt-2">
                                    Lihat Detail Laporan ({{ $notif->kode_unik }})
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($notifikasi_list->totalPages > 1)
                    <div class="mt-6 flex justify-center gap-2">
                        @foreach($notifikasi_list->getUrlRange(1, $notifikasi_list->totalPages) as $page => $url)
                            <a href="{{ $url }}" class="px-3.5 py-1.5 {{ $notifikasi_list->currentPage() == $page ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full text-xs font-semibold transition">
                                {{ $page }}
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </main>
</body>
</html>