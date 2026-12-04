# QUICK GUIDE PENGEMBANGAN SISTEM INFORMASI PELAPORAN BENCANA (SIPB)

## 1. Tujuan
Quick guide ini menjadi pedoman bagi seluruh anggota kelompok dalam mengembangkan SIPB menggunakan Laravel. Tujuannya agar penempatan file, penulisan kode, dan alur program tetap konsisten serta mudah dipahami oleh semua anggota.

## 2. Struktur Folder dan Fungsinya

### A. Views — Tampilan Website
Lokasi: `resources/views/`

Semua file tampilan website (Blade/PHP) dikelompokkan berdasarkan role pengguna.

```text
resources/views/
├── public/
│   ├── home.blade.php
│   ├── pengumuman.blade.php
│   └── riwayat-kasus.blade.php
│
├── admin/
│   └── ...
│
├── petugas/
│   └── ...
│
├── masyarakat/
│   └── ...
│
└── auth/
    ├── login.blade.php
    └── register.blade.php
```

**Ketentuan:**
- `public/` berisi halaman yang dapat diakses pengguna sebelum login.
- `admin/` berisi halaman khusus Admin.
- `petugas/` berisi halaman khusus Petugas.
- `masyarakat/` berisi halaman khusus Masyarakat yang sudah login.
- `auth/` berisi halaman Login dan Registrasi.

**Penting:** Pengunjung umum dan Masyarakat menggunakan homepage yang sama. Tidak perlu membuat dua homepage berbeda. Tampilan homepage menyesuaikan status login pengguna.

### B. Assets — CSS dan JavaScript
Lokasi: `public/assets/`

Semua file CSS, JavaScript, gambar, dan aset pendukung tampilan disimpan di sini dan dikelompokkan berdasarkan role.

```text
public/assets/
├── public/
│   ├── css/
│   ├── js/
│   └── img/
│
├── admin/
│   ├── css/
│   ├── js/
│   └── img/
│
├── petugas/
│   ├── css/
│   ├── js/
│   └── img/
│
├── masyarakat/
│   ├── css/
│   ├── js/
│   └── img/
│
└── auth/
    ├── css/
    └── js/
```

Contoh pemanggilan CSS di file Blade:

```blade
<link rel="stylesheet" href="{{ asset('assets/auth/css/login.css') }}">
```

Contoh pemanggilan JavaScript:

```blade
<script src="{{ asset('assets/auth/js/login.js') }}"></script>
```

### C. Routes — Pengaturan Alamat Halaman
Lokasi: `routes/`

File utama pengaturan route adalah `web.php`. Route tambahan dikelompokkan berdasarkan role.

```text
routes/
├── web.php
├── public.php
├── admin.php
├── petugas.php
└── masyarakat.php
```

**Ketentuan:**
- `web.php` menjadi file utama untuk mendaftarkan dan memuat route.
- `public.php` mengatur route halaman publik.
- `admin.php` mengatur route Admin.
- `petugas.php` mengatur route Petugas.
- `masyarakat.php` mengatur route Masyarakat.

File route tambahan harus dimuat melalui `web.php` agar dapat digunakan oleh Laravel.

### D. Controllers — Proses Backend
Lokasi: `app/Http/Controllers/`

Controller menangani proses backend, seperti menerima input, melakukan validasi, memanggil Model, dan mengirim data ke halaman.

```text
app/Http/Controllers/
├── Auth/
├── Public/
├── Admin/
├── Petugas/
└── Masyarakat/
```

Contoh:
- Controller Admin menangani proses yang berkaitan dengan Admin.
- Controller Petugas menangani proses yang berkaitan dengan Petugas.
- Controller Masyarakat menangani proses yang berkaitan dengan Masyarakat.
- Controller Public menangani proses halaman publik.

**Catatan:** Koneksi database tidak diatur langsung di Controller. Pengaturan koneksi berada di file `.env` dan `config/database.php`. Controller berinteraksi dengan database melalui Model.

## 3. Alur Kerja Program

1. Pengguna membuka website dan masuk ke homepage.
2. Jika belum login, pengguna dapat mengakses halaman publik serta memilih Login atau Registrasi.
3. Setelah login berhasil, sistem mengenali role pengguna.
4. Sistem memberikan akses sesuai role:
   - Admin → Dashboard Admin.
   - Petugas → Dashboard Petugas.
   - Masyarakat → Homepage yang sama, tetapi dalam kondisi sudah login.
5. Pengguna hanya dapat mengakses halaman yang sesuai dengan hak aksesnya.
6. Jika pengguna melakukan logout, sesi login berakhir dan pengguna kembali ke homepage.

## 4. Alur Pengembangan Fitur

Ketika mengerjakan suatu fitur, ikuti urutan berikut:

1. **Views:** Buat tampilan halaman di folder role yang sesuai.
2. **Assets:** Simpan CSS, JavaScript, dan gambar di `public/assets/` sesuai kelompok halaman.
3. **Controller:** Buat proses backend di folder Controller yang sesuai.
4. **Routes:** Daftarkan alamat halaman atau proses di file route sesuai role.
5. **Database/Model:** Gunakan Model yang sesuai untuk mengambil atau menyimpan data.
6. **Testing:** Pastikan fitur berjalan dan hak aksesnya sesuai.

## 5. Aturan Kerja Kelompok

- Simpan file sesuai fungsi dan kelompok pengguna.
- Gunakan penamaan file dan folder yang konsisten.
- Jangan mengubah file milik anggota lain tanpa koordinasi.
- Jangan mengubah struktur database atau konfigurasi koneksi tanpa persetujuan kelompok.
- Pastikan setiap fitur diuji sebelum dinyatakan selesai.
- Gunakan Git untuk mengelola perubahan kode dan menghindari konflik pekerjaan.

## 6. Ringkasan Lokasi File

| Kebutuhan | Lokasi |
|---|---|
| Tampilan website | `resources/views/` |
| CSS, JS, gambar | `public/assets/` |
| Route utama | `routes/web.php` |
| Route berdasarkan role | `routes/{role}.php` |
| Proses backend | `app/Http/Controllers/{role}/` |
| Model database | `app/Models/` |
| Konfigurasi database | `.env` dan `config/database.php` |

**Prinsip utama:**
Setiap anggota kelompok harus menempatkan file sesuai fungsinya. Views untuk tampilan, Assets untuk desain dan interaksi, Routes untuk alamat halaman, Controller untuk proses backend, dan Model untuk interaksi dengan database.

Dengan mengikuti pedoman ini, pengembangan SIPB diharapkan lebih terstruktur, konsisten, dan mudah dikerjakan bersama.