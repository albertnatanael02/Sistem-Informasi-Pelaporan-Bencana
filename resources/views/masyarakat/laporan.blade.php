<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="{{ route('index') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Laporan Saya</span>
                    <span class="block text-xs text-slate-500">Dashboard Masyarakat</span>
                </div>
            </a>
            <div class="flex gap-3 text-sm font-semibold text-slate-600">
                <a href="{{ route('index') }}" class="hover:text-red-600">Beranda</a>
                <a href="{{ route('masyarakat.dashboard') }}" class="hover:text-red-600">Dashboard</a>
                <a href="{{ route('masyarakat.buat-laporan') }}" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                    <i class="fa-solid fa-bullhorn mr-1.5"></i> Laporkan Bencana
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-red-600"></i> Daftar Laporan Anda
            </h1>
            <p class="text-xs text-slate-500 mb-6">Riwayat semua laporan yang pernah Anda kirimkan. (REQ-41, REQ-42, REQ-43)</p>

            @if($laporan_list->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                        <i class="fa-solid fa-file-alt text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-600 mb-2">Belum Ada Laporan</h3>
                    <p class="text-slate-400 text-sm mb-6">Anda belum pernah membuat laporan bencana.</p>
                    <a href="{{ route('masyarakat.buat-laporan') }}" class="inline-block px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition">
                        Buat Laporan Pertama
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 text-xs uppercase bg-slate-50">
                                <th class="py-3 px-3">Kode Laporan</th>
                                <th class="py-3 px-3">Jenis Bencana</th>
                                <th class="py-3 px-3">Lokasi</th>
                                <th class="py-3 px-3">Waktu Diri</th>
                                <th class="py-3 px-3">Status Verifikasi</th>
                                <th class="py-3 px-3">Status Penanganan</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($laporan_list as $lap)
                                @php
                                    $status_verifikasi_class = $lap->status_verifikasi == 'Disetujui' ? 'bg-emerald-100 text-emerald-800' : ($lap->status_verifikasi == 'Ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800');
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-3">
                                        <span class="font-bold text-slate-900 text-xs block">{{ $lap->kode_unik }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $lap->tanggal_laporan }} • {{ $lap->waktu_laporan }}</span>
                                    </td>
                                    <td class="py-3.5 px-3 font-semibold text-slate-800">{{ $lap->nama_bencana ?? $lap->jenisBencana->nama_bencana }}</td>
                                    <td class="py-3.5 px-3 text-xs text-slate-600">{{ $lap->nama_desa ?? $lap->desaWilayah->nama_desa ?? $lap->alamat_lokasi }}</td>
                                    <td class="py-3.5 px-3 text-xs text-slate-500">{{ $lap->alamat_lokasi }}</td>
                                    <td class="py-3.5 px-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $status_verifikasi_class }}">
                                            {{ $lap->status_verifikasi }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        @if($lap->tingkat_keparahan)
                                            <span class="text-xs font-semibold text-slate-700">{{ $lap->tingkat_keparahan }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum Ada</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-right">
                                        <a href="{{ route('masyarakat.detail-laporan', ['id' => $lap->id_laporan]) }}" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg mr-2 transition">
                                            Detil
                                        </a>
                                        @if($lap->status_verifikasi == 'Disetujui' && $lap->status_penanganan != 'Selesai' && $lap->status_penanganan != 'Ditutup')
                                            <a href="{{ route('masyarakat.tambah-update', ['id' => $lap->id_laporan]) }}" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg transition">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($laporan_list->totalPages > 1)
                    <div class="mt-6 flex justify-center gap-2">
                        @foreach($laporan_list->getUrlRange(1, $laporan_list->totalPages) as $page => $url)
                            <a href="{{ $url }}" class="px-3.5 py-1.5 {{ $laporan_list->currentPage() == $page ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full text-xs font-semibold transition">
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