<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Status Laporan - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-red-600"></i> Lacak Status Laporan
            </h1>
            <p class="text-xs text-slate-500 mb-6">Masukkan kode unik laporan untuk memeriksa status verifikasi dan penanganan tanpa harus login.</p>

            <form method="POST" action="{{ route('masyarakat.cek-status') }}" class="flex gap-3 mb-8">
                @csrf
                <input type="text" name="kode_unik" required placeholder="Contoh: LAP-674A1B2C3D" value="{{ old('kode_unik', $kode ?? '') }}"
                    class="flex-1 px-4 py-3 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 font-mono uppercase">
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-red-200">
                    Cari Status
                </button>
            </form>

            @if($error)
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $error }}</span>
                </div>
            @endif

            @if($laporan)
                <div class="border border-slate-200 rounded-2xl p-6 bg-slate-50/50 space-y-4">
                    <div class="flex flex-wrap justify-between items-center gap-2 border-b border-slate-200 pb-4">
                        <div>
                            <span class="text-xs text-slate-500">Kode Laporan:</span>
                            <span class="font-bold font-mono text-slate-900 text-sm ml-1">{{ $laporan->kode_unik }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500">Tanggal:</span>
                            <span class="font-bold text-slate-900 text-sm ml-1">{{ \Carbon\Carbon::parse($laporan->tanggal_laporan . ' ' . $laporan->waktu_laporan)->format('d/m/Y H:i') }} WIB</span>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-slate-500 block">Jenis Bencana</span>
                            <span class="font-bold text-slate-900">{{ $laporan->jenisBencana->nama_bencana ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Lokasi Desa</span>
                            <span class="font-bold text-slate-900">{{ $laporan->desaWilayah->nama_desa ?? '-' }}</span>
                        </div>
                        @if($laporan->sekolah)
                            <div class="md:col-span-2">
                                <span class="text-xs text-slate-500 block">Sekolah (MBG)</span>
                                <span class="font-bold text-slate-900">{{ $laporan->sekolah->nama_sekolah }}</span>
                            </div>
                        @endif
                        <div class="md:col-span-2">
                            <span class="text-xs text-slate-500 block">Alamat Detail</span>
                            <span class="font-bold text-slate-900">{{ $laporan->alamat_lokasi }}</span>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4 grid md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-xs text-slate-500 block mb-1">Status Verifikasi</span>
                            @php
                                $v_class = 'bg-slate-200 text-slate-700';
                                if ($laporan->status_verifikasi == 'Menunggu Verifikasi') $v_class = 'bg-amber-100 text-amber-800';
                                if ($laporan->status_verifikasi == 'Disetujui') $v_class = 'bg-emerald-100 text-emerald-800';
                                if ($laporan->status_verifikasi == 'Ditolak') $v_class = 'bg-red-100 text-red-800';
                            @endphp
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase {{ $v_class }}">
                                {{ $laporan->status_verifikasi }}
                            </span>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-xs text-slate-500 block mb-1">Status Penanganan</span>
                            @php
                                $p_class = 'bg-slate-200 text-slate-700';
                                if ($laporan->status_penanganan == 'Selesai') $p_class = 'bg-emerald-100 text-emerald-800';
                                if ($laporan->status_penanganan == 'Sedang Ditangani') $p_class = 'bg-blue-100 text-blue-800';
                            @endphp
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold uppercase {{ $p_class }}">
                                {{ $laporan->status_penanganan }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl border border-slate-200 text-xs text-slate-600">
                        <span class="font-bold text-slate-800 block mb-1">Catatan Privasi:</span>
                        Sesuai standar privasi SRS (REQ-63), NIK dan nama lengkap pelapor disembunyikan pada pencarian publik untuk melindungi data pribadi pelapor.
                    </div>
                </div>
            @endif
        </div>
    </main>
</body>
</html>