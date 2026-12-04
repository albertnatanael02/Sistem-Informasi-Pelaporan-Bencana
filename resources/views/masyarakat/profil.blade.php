<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans">
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
            <a href="{{ route('masyarakat.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900">Profil Warga</span>
                    <span class="block text-xs text-slate-500">SIPB Portal Masyarakat</span>
                </div>
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('masyarakat.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-red-600 transition">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Notifikasi Pesan -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-xmark text-red-600"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h1 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-user-circle text-red-600"></i> Pengaturan Profil Masyarakat
            </h1>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Tampilan Profil Saat Ini -->
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200">
                    <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-slate-500"></i> Data Tersimpan
                    </h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-slate-200 pb-2">
                            <span class="text-slate-500">NIK:</span>
                            <span class="font-bold text-slate-900">{{ $masyarakat->nik }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-200 pb-2">
                            <span class="text-slate-500">Nama:</span>
                            <span class="font-bold text-slate-900">{{ $masyarakat->nama_masyarakat }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-200 pb-2">
                            <span class="text-slate-500">No HP:</span>
                            <span class="font-bold text-slate-900">{{ $masyarakat->no_hp ?: 'Tidak Ada' }}</span>
                        </div>
                        <div class="flex justify-between pb-2">
                            <span class="text-slate-500">Username:</span>
                            <span class="font-bold text-slate-900">{{ $masyarakat->username }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form Edit Profil -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-white">
                    <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square text-red-600"></i> Edit Data
                    </h2>
                    <form method="POST" action="{{ route('masyarakat.profil.update') }}" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label for="nik" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">NIK *</label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik', $masyarakat->nik) }}" required maxlength="255"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="nama_masyarakat" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap *</label>
                            <input type="text" id="nama_masyarakat" name="nama_masyarakat" value="{{ old('nama_masyarakat', $masyarakat->nama_masyarakat) }}" required maxlength="100"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="no_hp" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">No HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $masyarakat->no_hp) }}" maxlength="20"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>

                        <div>
                            <label for="username" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username', $masyarakat->username) }}" required maxlength="50"
                                class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-red-200">
                            <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
