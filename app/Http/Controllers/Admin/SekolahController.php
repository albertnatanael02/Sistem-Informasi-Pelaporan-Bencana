<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SekolahController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));
        $idDesaFilter = $request->get('id_desa', '');

        $query = DB::table('sekolah as s')
            ->join('desa_wilayah as d', 's.id_desa', '=', 'd.id_desa')
            ->join('kecamatan as k', 'd.id_kecamatan', '=', 'k.id_kecamatan')
            ->join('kabupaten_kota as kk', 'k.id_kabupaten_kota', '=', 'kk.id_kabupaten_kota')
            ->join('provinsi as p', 'kk.id_provinsi', '=', 'p.id_provinsi')
            ->select(
                's.id_sekolah',
                's.id_desa',
                's.nama_sekolah',
                's.alamat_sekolah',
                'd.nama_desa',
                'k.nama_kecamatan',
                'kk.nama_kabupaten_kota',
                'kk.jenis_wilayah',
                'p.nama_provinsi'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('s.nama_sekolah', 'ILIKE', "%{$search}%")
                  ->orWhere('s.alamat_sekolah', 'ILIKE', "%{$search}%")
                  ->orWhere('d.nama_desa', 'ILIKE', "%{$search}%")
                  ->orWhere('k.nama_kecamatan', 'ILIKE', "%{$search}%");
            });
        }

        if ($idDesaFilter !== '') {
            $query->where('s.id_desa', $idDesaFilter);
        }

        $sekolahList = $query->orderBy('s.id_sekolah', 'desc')->paginate(15)->withQueryString();

        // HANYA muat desa yang sudah memiliki data sekolah (untuk dropdown filter atas)
        $desaList = DB::table('desa_wilayah as d')
            ->join('sekolah as s', 's.id_desa', '=', 'd.id_desa')
            ->join('kecamatan as k', 'd.id_kecamatan', '=', 'k.id_kecamatan')
            ->join('kabupaten_kota as kk', 'k.id_kabupaten_kota', '=', 'kk.id_kabupaten_kota')
            ->join('provinsi as p', 'kk.id_provinsi', '=', 'p.id_provinsi')
            ->select(
                'd.id_desa',
                'd.nama_desa',
                'k.nama_kecamatan',
                'kk.nama_kabupaten_kota',
                'kk.jenis_wilayah',
                'p.nama_provinsi'
            )
            ->distinct()
            ->orderBy('d.nama_desa')
            ->get();

        // Muat daftar Provinsi saja (~38 baris) untuk dropdown berjenjang di modal Tambah/Edit
        $provinsiList = DB::table('provinsi')->orderBy('nama_provinsi')->get();

        $totalSekolah = DB::table('sekolah')->count();

        return view('admin.sekolah.index', compact(
            'sekolahList',
            'desaList',
            'provinsiList',
            'totalSekolah',
            'search',
            'idDesaFilter'
        ));
    }

    /**
     * Endpoint AJAX ringan untuk dropdown wilayah berjenjang (Kabupaten -> Kecamatan -> Desa)
     */
    public function ajaxWilayah(Request $request)
    {
        $level = $request->query('level');
        $parentId = (int) $request->query('parent_id');

        if ($level === 'kabupaten') {
            return response()->json(
                DB::table('kabupaten_kota')
                    ->where('id_provinsi', $parentId)
                    ->orderBy('nama_kabupaten_kota')
                    ->get(['id_kabupaten_kota', 'nama_kabupaten_kota', 'jenis_wilayah'])
            );
        }

        if ($level === 'kecamatan') {
            return response()->json(
                DB::table('kecamatan')
                    ->where('id_kabupaten_kota', $parentId)
                    ->orderBy('nama_kecamatan')
                    ->get(['id_kecamatan', 'nama_kecamatan'])
            );
        }

        if ($level === 'desa') {
            return response()->json(
                DB::table('desa_wilayah')
                    ->where('id_kecamatan', $parentId)
                    ->orderBy('nama_desa')
                    ->get(['id_desa', 'nama_desa'])
            );
        }

        return response()->json([]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_desa' => 'required|exists:desa_wilayah,id_desa',
            'nama_sekolah' => 'required|string|max:150',
            'alamat_sekolah' => 'required|string|max:255',
        ], [
            'id_desa.required' => 'Desa/Kelurahan wajib dipilih.',
            'id_desa.exists' => 'Desa/Kelurahan tidak valid.',
            'nama_sekolah.required' => 'Nama sekolah wajib diisi.',
            'alamat_sekolah.required' => 'Alamat sekolah wajib diisi.',
        ]);

        DB::table('sekolah')->insert([
            'id_desa' => $request->id_desa,
            'nama_sekolah' => trim($request->nama_sekolah),
            'alamat_sekolah' => trim($request->alamat_sekolah),
        ]);

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_desa' => 'required|exists:desa_wilayah,id_desa',
            'nama_sekolah' => 'required|string|max:150',
            'alamat_sekolah' => 'required|string|max:255',
        ]);

        DB::table('sekolah')->where('id_sekolah', $id)->update([
            'id_desa' => $request->id_desa,
            'nama_sekolah' => trim($request->nama_sekolah),
            'alamat_sekolah' => trim($request->alamat_sekolah),
        ]);

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            DB::table('sekolah')->where('id_sekolah', $id)->delete();
            return redirect()->route('admin.sekolah.index')
                ->with('success', 'Data sekolah berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.sekolah.index')
                ->with('error', 'Data sekolah tidak dapat dihapus karena masih terhubung dengan data laporan.');
        }
    }

    public function downloadTemplate()
    {
        $sampleDesa = DB::table('desa_wilayah')->orderBy('id_desa')->limit(2)->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_sekolah.csv"',
        ];

        $callback = function () use ($sampleDesa) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['id_desa', 'nama_sekolah', 'alamat_sekolah']);

            $id1 = $sampleDesa[0]->id_desa ?? 1;
            $id2 = $sampleDesa[1]->id_desa ?? $id1;

            fputcsv($file, [$id1, 'SD Negeri 01 Contoh', 'Jl. Pendidikan No. 10']);
            fputcsv($file, [$id2, 'SMP Negeri 02 Contoh', 'Jl. Merdeka No. 25']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'file_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes' => 'Format file harus berupa .csv.',
        ]);

        $path = $request->file('file_csv')->getRealPath();
        $rawContent = file_get_contents($path);
        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);
        $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));

        if (count($lines) < 2) {
            return redirect()->route('admin.sekolah.index')
                ->with('error', 'File CSV kosong atau tidak memiliki baris data.');
        }

        $delimiter = substr_count($lines[0], ';') > substr_count($lines[0], ',') ? ';' : ',';
        $headerRow = array_map(fn($h) => strtolower(trim($h)), str_getcsv($lines[0], $delimiter));

        $idxDesa = array_search('id_desa', $headerRow);
        if ($idxDesa === false) {
            $idxDesa = array_search('nama_desa', $headerRow);
        }
        $idxNama = array_search('nama_sekolah', $headerRow);
        $idxAlamat = array_search('alamat_sekolah', $headerRow);

        if ($idxDesa === false || $idxNama === false || $idxAlamat === false) {
            return redirect()->route('admin.sekolah.index')
                ->with('error', 'Header CSV tidak sesuai. Pastikan kolom wajib ada: id_desa (atau nama_desa), nama_sekolah, alamat_sekolah.');
        }

        // Cache lokal per baris CSV agar tidak memuat 83.000 desa sekaligus ke RAM
        $desaCache = [];
        $inserted = 0;
        $skipped = 0;
        $errors = [];

        for ($i = 1; $i < count($lines); $i++) {
            if (trim($lines[$i]) === '') {
                continue;
            }

            $row = str_getcsv($lines[$i], $delimiter);
            $desaVal = trim($row[$idxDesa] ?? '');
            $namaSekolah = trim($row[$idxNama] ?? '');
            $alamatSekolah = trim($row[$idxAlamat] ?? '');

            if ($desaVal === '' || $namaSekolah === '' || $alamatSekolah === '') {
                $skipped++;
                $errors[] = "Baris " . ($i + 1) . ": data tidak lengkap.";
                continue;
            }

            $cacheKey = strtolower($desaVal);
            if (!array_key_exists($cacheKey, $desaCache)) {
                $idDesa = null;
                if (is_numeric($desaVal)) {
                    $found = DB::table('desa_wilayah')->where('id_desa', (int) $desaVal)->value('id_desa');
                    $idDesa = $found ? (int) $found : null;
                } else {
                    $cleanName = trim(preg_replace('/^(desa|kelurahan|kel\.?)\s+/i', '', $desaVal));
                    $found = DB::table('desa_wilayah')
                        ->whereRaw('LOWER(nama_desa) = ?', [strtolower($desaVal)])
                        ->orWhereRaw('LOWER(nama_desa) = ?', [strtolower($cleanName)])
                        ->value('id_desa');
                    $idDesa = $found ? (int) $found : null;
                }
                $desaCache[$cacheKey] = $idDesa;
            }

            $idDesa = $desaCache[$cacheKey];

            if (!$idDesa) {
                $skipped++;
                $errors[] = "Baris " . ($i + 1) . ": wilayah '{$desaVal}' tidak ditemukan.";
                continue;
            }

            $exists = DB::table('sekolah')
                ->where('id_desa', $idDesa)
                ->whereRaw('LOWER(nama_sekolah) = ?', [strtolower($namaSekolah)])
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            DB::table('sekolah')->insert([
                'id_desa' => $idDesa,
                'nama_sekolah' => $namaSekolah,
                'alamat_sekolah' => $alamatSekolah,
            ]);
            $inserted++;
        }

        $msg = "Import selesai: {$inserted} sekolah berhasil ditambahkan";
        if ($skipped > 0) {
            $msg .= ", {$skipped} baris dilewati (duplikat/tidak valid).";
        } else {
            $msg .= ".";
        }

        return redirect()->route('admin.sekolah.index')
            ->with('success', $msg)
            ->with('import_errors', array_slice($errors, 0, 5));
    }
}