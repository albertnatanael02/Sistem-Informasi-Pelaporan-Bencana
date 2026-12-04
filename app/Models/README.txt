# Model Laravel - Sistem Informasi Pelaporan Bencana

Berisi 19 model Eloquent berdasarkan query SQL yang diberikan.

## Instalasi
Salin seluruh file PHP ke folder:

    app/Models/

Jika folder `app/Models` belum ada, buat folder tersebut.

## Catatan
- Semua model menggunakan `$timestamps = false` karena tabel SQL tidak memiliki `created_at` dan `updated_at`.
- Primary key dan nama tabel ditetapkan secara eksplisit karena mengikuti penamaan pada SQL.
- Relasi Eloquent dibuat berdasarkan foreign key yang tersedia pada SQL.
- Kolom password disimpan pada `password_hash`. Jangan pernah menyimpan password dalam bentuk teks biasa; gunakan `Hash::make()` saat membuat atau memperbarui password.
- Model `Admin` tidak diberi relasi karena tabel `admin` tidak memiliki foreign key pada SQL.
- Tipe `TIME` dibiarkan sebagai nilai string bawaan database agar tidak mengubah format waktunya secara tidak sengaja.
