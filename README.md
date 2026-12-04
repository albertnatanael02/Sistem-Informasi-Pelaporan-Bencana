# DOKUMENTASI STRUKTUR FOLDER PROYEK
## Sistem Informasi Pelaporan Bencana (SIPB)

Dokumen ini menjelaskan fungsi dan tujuan setiap folder serta file utama dalam proyek SIPB berbasis Laravel. Tujuannya adalah agar seluruh anggota kelompok memahami lokasi penyimpanan kode, tampilan, aset, konfigurasi, database, dan file pendukung lainnya.

---

## 1. Struktur Folder Utama

### `app/`
**Fungsi:** Tempat menyimpan kode utama aplikasi Laravel.

Folder ini berisi logika dan komponen yang menjalankan fitur-fitur SIPB.

- `Http/Controllers/` — Menyimpan controller yang mengatur proses aplikasi, seperti login, pengelolaan laporan bencana, verifikasi, dan dashboard.
- `Models/` — Menyimpan model yang mewakili tabel database, misalnya Admin, Petugas, Masyarakat, dan Laporan.
- `Providers/` — Menyimpan service provider untuk mendaftarkan dan mengatur layanan aplikasi Laravel.

**Tujuan:** Memisahkan logika aplikasi agar kode lebih terstruktur dan mudah dikembangkan.

### `assets/`
**Fungsi:** Tempat menyimpan aset frontend tambahan yang digunakan dalam pengembangan aplikasi.

Contohnya:
- File CSS.
- File JavaScript.
- Gambar.
- Ikon dan aset tampilan lainnya.

**Tujuan:** Mengelompokkan aset tambahan agar tidak bercampur dengan kode backend.

Catatan: `assets/` merupakan folder tambahan proyek, bukan folder inti bawaan Laravel.

### `backend/`
**Fungsi:** Folder tambahan proyek untuk menyimpan file atau komponen yang berkaitan dengan bagian backend.

**Tujuan:** Menjadi tempat pengorganisasian komponen backend tambahan jika memang digunakan dalam proyek.

Catatan: Folder ini bukan struktur inti bawaan Laravel. Isi dan aturan penggunaannya perlu disesuaikan dengan implementasi proyek.

### `bootstrap/`
**Fungsi:** Menyimpan file yang digunakan Laravel untuk proses awal menjalankan aplikasi.

- `cache/` — Menyimpan hasil cache konfigurasi dan komponen tertentu untuk membantu proses pemuatan aplikasi.

**Tujuan:** Mendukung proses inisialisasi dan meningkatkan efisiensi aplikasi Laravel.

### `config/`
**Fungsi:** Menyimpan konfigurasi aplikasi Laravel.

Contohnya:
- Konfigurasi database.
- Konfigurasi autentikasi.
- Konfigurasi email.
- Konfigurasi file storage.
- Konfigurasi layanan aplikasi.

**Tujuan:** Memusatkan pengaturan aplikasi agar mudah dikelola tanpa mencampurkannya dengan logika fitur.

### `database/`
**Fungsi:** Menyimpan file yang berkaitan dengan struktur dan data awal database.

- `factories/` — Membuat data contoh secara otomatis untuk kebutuhan pengujian.
- `migrations/` — Mendefinisikan struktur tabel database, seperti tabel pengguna, laporan, wilayah, dan notifikasi.
- `seeders/` — Mengisi database dengan data awal atau data contoh.

**Tujuan:** Mengelola struktur database dan memudahkan pembuatan database yang konsisten bagi seluruh anggota kelompok.

### `docs/`
**Fungsi:** Menyimpan dokumentasi pendukung proyek.

Contohnya:
- Dokumentasi pengembangan.
- Panduan penggunaan aplikasi.
- Catatan teknis.
- Dokumen pendukung implementasi.

**Tujuan:** Menjadi pusat dokumentasi agar anggota kelompok dapat memahami kebutuhan dan proses pengembangan SIPB.

### `public/`
**Fungsi:** Menjadi folder yang dapat diakses langsung oleh browser sebagai direktori publik aplikasi.

- `images/` — Menyimpan gambar yang digunakan pada halaman website.
- `assets/` — Menyimpan aset frontend siap pakai, misalnya CSS, JavaScript, plugin, font, dan gambar.

**Tujuan:** Menyediakan file yang dibutuhkan browser untuk menampilkan tampilan aplikasi.

### `resources/`
**Fungsi:** Menyimpan bahan utama untuk membangun tampilan dan frontend aplikasi.

- `css/` — Menyimpan kode CSS buatan sendiri untuk mengatur desain dan tampilan SIPB.
- `js/` — Menyimpan kode JavaScript buatan sendiri untuk mengatur interaksi halaman.
- `views/` — Menyimpan file tampilan Laravel menggunakan Blade, seperti halaman login, homepage, dashboard Admin, dan dashboard Petugas.

**Tujuan:** Memisahkan kode tampilan dari logika backend dan menyediakan tempat pengembangan antarmuka aplikasi.

### `routes/`
**Fungsi:** Menyimpan pengaturan alamat atau URL yang dapat diakses pengguna.

Contohnya:
- Halaman utama.
- Halaman login.
- Halaman dashboard Admin.
- Halaman dashboard Petugas.
- Halaman laporan bencana.

**Tujuan:** Mengatur hubungan antara URL, controller, dan halaman yang ditampilkan aplikasi.

### `storage/`
**Fungsi:** Menyimpan file yang dihasilkan atau digunakan selama aplikasi berjalan.

Contohnya:
- Foto laporan bencana.
- Foto pembaruan laporan.
- File log aktivitas aplikasi.
- File cache dan file sementara.

**Tujuan:** Menyimpan file aplikasi yang tidak seharusnya dicampurkan dengan kode program.

### `tests/`
**Fungsi:** Menyimpan kode untuk menguji fungsi aplikasi.

- `Feature/` — Menguji fitur aplikasi secara menyeluruh, misalnya proses login dan pembuatan laporan.
- `Unit/` — Menguji bagian kecil kode secara terpisah, misalnya fungsi perhitungan atau validasi tertentu.

**Tujuan:** Memastikan fitur SIPB berjalan sesuai kebutuhan dan mengurangi kesalahan saat pengembangan.

### `vendor/`
**Fungsi:** Menyimpan library dan paket PHP pihak ketiga yang dibutuhkan Laravel.

Folder ini dibuat dan dikelola oleh Composer.

**Tujuan:** Menyediakan dependensi yang diperlukan agar aplikasi dapat berjalan.

Catatan: Jangan mengubah atau menyimpan kode buatan sendiri secara langsung di folder ini.

---

## 2. Fungsi File Utama di Root Proyek

| File | Fungsi |
|---|---|
| `.editorconfig` | Menyamakan aturan format penulisan kode antaranggota kelompok. |
| `.env` | Menyimpan konfigurasi lingkungan lokal, seperti koneksi database dan pengaturan aplikasi. |
| `.env.example` | Menyediakan contoh konfigurasi `.env` untuk anggota kelompok lain. |
| `.gitattributes` | Mengatur perlakuan Git terhadap jenis file tertentu. |
| `.gitignore` | Menentukan file dan folder yang tidak perlu dimasukkan ke Git. |
| `.npmrc` | Menyimpan konfigurasi npm jika diperlukan. |
| `AGENTS.md` | Menyimpan instruksi untuk AI Agent atau alat bantu pengembangan yang mendukungnya. |
| `CLAUDE.md` | Menyimpan instruksi untuk Claude Code jika digunakan. |
| `artisan` | Menjalankan perintah Laravel melalui terminal. |
| `composer.json` | Mendefinisikan dependensi PHP dan konfigurasi Composer proyek. |
| `composer.lock` | Mengunci versi dependensi PHP agar instalasi konsisten. |
| `package.json` | Mendefinisikan dependensi dan perintah pengembangan frontend. |
| `package-lock.json` | Mengunci versi dependensi npm jika tersedia. |
| `phpunit.xml` | Mengatur konfigurasi pengujian otomatis. |
| `README.md` | Menyimpan informasi umum, panduan instalasi, dan cara menjalankan proyek. |
| `vite.config.js` | Mengatur proses pemrosesan aset frontend menggunakan Vite. |

---

## 3. Panduan Lokasi Penyimpanan Saat Mengembangkan SIPB

Agar tidak salah menyimpan file, berikut aturan praktis yang dapat digunakan seluruh anggota kelompok.

| Kebutuhan | Lokasi penyimpanan |
|---|---|
| Membuat controller | `app/Http/Controllers/` |
| Membuat model database | `app/Models/` |
| Membuat struktur tabel | `database/migrations/` |
| Mengisi data awal | `database/seeders/` |
| Membuat halaman Blade | `resources/views/` |
| Membuat CSS khusus SIPB | `resources/css/` |
| Membuat JavaScript khusus SIPB | `resources/js/` |
| Menyimpan CSS/JS template siap pakai | `public/assets/` |
| Menyimpan gambar publik | `public/images/` atau `public/assets/images/` |
| Mengatur URL halaman | `routes/` |
| Menyimpan foto laporan yang diunggah | `storage/app/public/` |
| Menyimpan konfigurasi aplikasi | `.env` dan `config/` |
| Membuat pengujian fitur | `tests/Feature/` |
| Membuat pengujian unit | `tests/Unit/` |
| Menyimpan dokumentasi proyek | `docs/` |

---

## 4. Aturan Kerja Sama Antaranggota Kelompok

Untuk menjaga proyek tetap rapi dan menghindari konflik saat pengembangan, seluruh anggota kelompok diharapkan mengikuti aturan berikut:

1. Jangan menyimpan controller atau model di luar folder yang telah ditentukan.
2. Jangan menyimpan file tampilan Blade di folder `public/`; simpan di `resources/views/`.
3. Pisahkan CSS dan JavaScript buatan sendiri dari file bawaan template.
4. Jangan mengubah isi folder `vendor/` secara manual.
5. Jangan mengunggah file `.env` yang berisi konfigurasi rahasia ke repositori Git.
6. Gunakan migration untuk perubahan struktur database agar perubahan dapat diterapkan oleh seluruh anggota kelompok.
7. Simpan dokumentasi teknis dan panduan pengembangan di folder `docs/`.
8. Jika menambahkan folder baru, sepakati terlebih dahulu fungsi dan lokasi folder tersebut bersama anggota kelompok.

---

## 5. Kesimpulan

Struktur folder proyek SIPB dibuat untuk memisahkan setiap bagian aplikasi berdasarkan tanggung jawabnya. Folder `app/` digunakan untuk logika aplikasi, `database/` untuk pengelolaan database, `resources/` untuk pengembangan tampilan, `public/` untuk aset yang diakses browser, `routes/` untuk pengaturan URL, dan `storage/` untuk penyimpanan file aplikasi.

Dengan memahami fungsi masing-masing folder, seluruh anggota kelompok dapat bekerja lebih terarah, menyimpan file pada lokasi yang benar, serta mempermudah proses integrasi dan pemeliharaan aplikasi SIPB.