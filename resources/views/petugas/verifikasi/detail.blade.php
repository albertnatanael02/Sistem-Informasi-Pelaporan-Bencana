
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 p-8">

    <div class="max-w-4xl mx-auto">

        <a href="{{ route('petugas.verifikasi') }}"
           class="text-blue-600 hover:underline">
            ← Kembali ke Verifikasi
        </a>

        <div class="bg-white rounded-xl shadow p-6 mt-5">

            <h1 class="text-2xl font-bold mb-6">
                Detail Laporan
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

            <div class="space-y-4">

                <div>
                    <p class="text-slate-500 text-sm">Kode Laporan</p>
                    <p class="font-semibold">{{ $laporan->kode_unik }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Judul Laporan</p>
                    <p class="font-semibold">{{ $laporan->judul_laporan }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Deskripsi</p>
                    <p>{{ $laporan->deskripsi }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Alamat Lokasi</p>
                    <p>{{ $laporan->alamat_lokasi }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Tanggal Kejadian</p>
                    <p>{{ $laporan->tanggal_kejadian }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Waktu Kejadian</p>
                    <p>{{ $laporan->waktu_kejadian }}</p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Status Verifikasi</p>
                    <p class="font-semibold">
                        {{ $laporan->status_verifikasi }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 text-sm">Tingkat Keparahan</p>
                    <p class="font-semibold">
                        {{ $laporan->tingkat_keparahan ?: 'Belum ditetapkan (menunggu verifikasi petugas)' }}
                    </p>
                </div>

            </div>

            @if($laporan->status_verifikasi === 'Menunggu Verifikasi')

                <hr class="my-6">

                <h2 class="text-lg font-bold mb-4">
                    Tindakan Verifikasi
                </h2>

                <!-- Form untuk menyetujui laporan -->
                <form action="{{ route('petugas.verifikasi.setujui', $laporan->id_laporan) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyetujui laporan ini?')">

                    @csrf

                    <div class="mb-4">
                        <label for="tingkat_keparahan" class="block font-semibold mb-2">
                            Tingkat Keparahan
                        </label>

                        <select name="tingkat_keparahan"
                                id="tingkat_keparahan"
                                required
                                class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Tingkat Keparahan --</option>
                            @foreach (['Rendah', 'Sedang', 'Tinggi'] as $tingkat)
                                <option value="{{ $tingkat }}" {{ old('tingkat_keparahan') === $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach
                        </select>

                        @error('tingkat_keparahan')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700">
                        Setujui Laporan
                    </button>

                </form>

                <!-- Form untuk menolak laporan -->
                <form action="{{ route('petugas.verifikasi.tolak', $laporan->id_laporan) }}"
                      method="POST"
                      class="mt-6">

                    @csrf

                    <label class="block font-semibold mb-2">
                        Alasan Penolakan
                    </label>

                    <textarea name="alasan_penolakan"
                              rows="4"
                              required
                              class="w-full border rounded-lg p-3"
                              placeholder="Tuliskan alasan penolakan laporan...">{{ old('alasan_penolakan') }}</textarea>

                    @error('alasan_penolakan')
                        <p class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menolak laporan ini?')"
                            class="bg-red-600 text-white px-5 py-3 rounded-lg hover:bg-red-700 mt-3">
                        Tolak Laporan
                    </button>

                </form>

            @else

                <div class="mt-6 bg-slate-100 p-4 rounded-lg">
                    <p class="font-semibold text-slate-700">
                        Laporan ini sudah diproses.
                    </p>
                    <p class="text-sm text-slate-600">
                        Tindakan verifikasi tidak tersedia lagi.
                    </p>
                </div>

            @endif

        </div>

    </div>

</body>
</html>
