<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Bencana - SIPB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../assets/masyarakat.css" />
    <script>window.userId = {{ $masyarakat->id_masyarakat ?? 'null' }};</script>
    <script src="../assets/masyarakat.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-slate-200 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('index') }}" class="text-xl font-extrabold text-red-600 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> SIPB
            </a>
            <nav class="flex gap-4 text-sm font-semibold text-slate-600">
                <a href="{{ route('index') }}" class="hover:text-red-600">Beranda</a>
                <a href="{{ route('masyarakat.dashboard') }}" class="hover:text-red-600">Dashboard</a>
                <a href="{{ route('masyarakat.laporan') }}" class="hover:text-red-600">Laporan Saya</a>
            </nav>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-10">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-red-600"></i> Buat Laporan Bencana 
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">Dilengkapi fitur Draft Offline otomatis.</p>
                </div>
                <div id="connection-status" class="px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" id="status-dot"></span>
                    <span id="status-text">Online (Draft Disimpan Lokal)</span>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm mb-4"><strong>Berhasil!</strong> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm mb-4">{{ session('error') }}</div>
            @endif

            <form id="laporan-form" action="{{ route('masyarakat.buat-laporan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <fieldset class="border p-4 rounded-xl border-slate-200 bg-slate-50/50">
                    <legend class="text-base font-bold text-slate-700 px-2">Identitas Pelapor (Otomatis)</legend>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">NIK</label>
                            <input type="text" name="nik" value="{{ $masyarakat->nik ?? '' }}" required readonly class="w-full p-2.5 border rounded-lg bg-slate-100 text-sm font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ $masyarakat->nama_masyarakat ?? '' }}" required readonly class="w-full p-2.5 border rounded-lg bg-slate-100 text-sm font-bold text-slate-700">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded-xl border-slate-200">
                    <legend class="text-base font-bold text-slate-700 px-2">Detail Kejadian Bencana</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Bencana</label>
                            <select name="jenis_bencana" id="jenis_bencana" required class="w-full p-2.5 border rounded-lg text-sm">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenisBencana as $jenis)
                                    <option value="{{ $jenis->id_jenis_bencana }}">{{ $jenis->nama_bencana }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Wilayah (Desa)</label>
                            <select name="desa_id" id="desa_id" required class="w-full p-2.5 border rounded-lg text-sm">
                                <option value="">-- Pilih Desa --</option>
                                @foreach($desaWilayah as $desa)
                                    <option value="{{ $desa->id_desa }}">{{ $desa->nama_desa }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Detail</label>
                            <input type="text" name="alamat_lokasi" id="alamat_lokasi" placeholder="Contoh: Jl. Raya No. 12" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                    </div>

                    <!-- Form Dinamis MBG -->
                    <div id="mbg_form" class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl hidden">
                        <p class="text-sm font-bold text-amber-900 mb-3"><i class="fa-solid fa-school text-amber-700 mr-1"></i> Detail Khusus Kasus Keracunan MBG (Makan Bergizi Gratis)</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Sekolah Terkait</label>
                                <select name="sekolah_id" id="sekolah_id" class="w-full p-2.5 border rounded-lg text-sm">
                                    <option value="">-- Pilih Sekolah --</option>
                                    @foreach($sekolah as $sekolah)
                                        <option value="{{ $sekolah->id_sekolah }}">{{ $sekolah->nama_sekolah }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Korban Terdampak</label>
                                <input type="number" name="jumlah_korban" id="jumlah_korban" value="0" min="0" class="w-full p-2.5 border rounded-lg text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Kejadian</label>
                            <input type="date" name="tanggal_kejadian" id="tanggal_kejadian" value="{{ date('Y-m-d') }}" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Waktu Kejadian</label>
                            <input type="time" name="waktu_kejadian" id="waktu_kejadian" value="{{ date('H:i') }}" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border p-4 rounded-xl border-slate-200">
                    <legend class="text-base font-bold text-slate-700 px-2">Judul, Deskripsi & Bukti Foto</legend>
                    <div class="space-y-4 mt-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Judul Laporan</label>
                            <input type="text" name="judul_laporan" id="judul_laporan" placeholder="Contoh: Banjir Bandang RT 04" required class="w-full p-2.5 border rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Kronologi Kejadian</label>
                            <textarea name="deskripsi" id="deskripsi" rows="5" required placeholder="Jelaskan kronologi kejadian secara rinci..." class="w-full p-3 border rounded-lg text-sm focus:ring-red-500 focus:border-red-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Upload Bukti Foto (Maks 5 Foto, Max 5MB/file)</label>
                            <input type="file" name="foto_bukti[]" multiple accept="image/*" class="w-full text-sm p-2 border rounded-lg bg-slate-50">
                        </div>
                    </div>
                </fieldset>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 py-3.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-base shadow-lg transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Laporan ke Sistem
                    </button>
                    <button type="button" id="btn-save-draft" onclick="manualSaveDraft()" class="px-5 py-3.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition flex items-center gap-2" title="Simpan draft secara manual">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Draft
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>