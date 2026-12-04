<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Update Laporan - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <header class="bg-white shadow-sm border-b border-slate-200 p-4">
        <div class="max-w-xl mx-auto flex justify-between items-center">
            <a href="{{ route('masyarakat.detail-laporan', ['id' => $laporan->id_laporan]) }}" class="text-sm font-semibold text-slate-600 hover:text-red-600">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Detail
            </a>
            <span class="text-xs font-bold text-slate-400">Kode: {{ $laporan->kode_unik }}</span>
        </div>
    </header>

    <main class="max-w-xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-pen text-emerald-600"></i> Tambah Perkembangan / Update
            </h1>
            <p class="text-xs text-slate-500 mb-6">Berikan informasi atau foto terbaru mengenai situasi di lapangan.</p>

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm mb-4">{{ session('error') }}</div>
            @endif

            <form action="{{ route('masyarakat.tambah-update', ['id' => $laporan->id_laporan]) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Deskripsi Update (Wajib)</label>
                    <textarea name="deskripsi_update" rows="5" required placeholder="Tuliskan perkembangan situasi terkini..." class="w-full p-3 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm">{{ old('deskripsi_update', $laporan->updateLaporan->first()->deskripsi_update ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Foto Bukti Terbaru (Opsional, Max 5MB)</label>
                    <input type="file" name="foto_update" accept="image/*" class="w-full text-sm p-2 border border-slate-300 rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition">
                    Kirim Update
                </button>
            </form>
        </div>
    </main>
</body>
</html>