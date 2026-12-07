# Pertemuan 10 — PHP dan MySQL: Sistem PPDB

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Aplikasi pada pertemuan sebelumnya dikembangkan menjadi portal PPDB SMK Harapan dengan database relasional. Selain data calon siswa, terdapat tabel akun, jurusan, dan sesi login.

## Langkah pengerjaan

1. Buat database MySQL dan import `database/schema.sql`. Relasi `calon_siswa.user_id` menghubungkan biodata dengan akun, sedangkan `jurusan_id` menghubungkan pilihan jurusan.
2. Siapkan koneksi database di `api/store.php` melalui variabel lingkungan. Query menggunakan prepared statement.
3. Buat halaman masuk dan registrasi. Password disimpan dengan `password_hash()`, lalu dicek menggunakan `password_verify()`.
4. Buat dashboard siswa untuk pengisian biodata dan status. Dashboard admin menampilkan jumlah pendaftar, data siswa, jurusan, dan laporan.

## Hasil

- Siswa dapat membuat akun, login, mengisi biodata dan memilih jurusan.
- Admin dapat melihat data pendaftar, menambah atau menghapus jurusan yang belum digunakan, serta melihat laporan.
- Data akun, jurusan dan pendaftar disimpan dalam tabel yang berbeda. Verifikasi status dikembangkan pada pertemuan berikutnya.

## Menjalankan project

PHP 8.2+ diperlukan. Jalankan dari root repository:

```bash
php -S localhost:8000 api/index.php
```

Buka `http://localhost:8000`. Tanpa konfigurasi MySQL, mode latihan lokal memakai file JSON di direktori sementara. Mode tersebut bukan pengganti pengujian MySQL dan tidak digunakan pada Vercel. Untuk memilih lokasi data lokal, atur `LOCAL_DATA_FILE` ke path di luar repo. Jangan gunakan data pribadi sungguhan.

Akun admin khusus mode lokal: `admin@local.test` / `AdminLatihan123!`. Siswa membuat akun melalui menu Buat akun. Akun demo tidak otomatis dibuat pada Vercel atau ketika menggunakan MySQL.

### Menggunakan MySQL

1. Buat database terpisah untuk project ini (misalnya `ppdb_10`). Import `database/schema.sql` ke database itu. Skema disiapkan lengkap agar bisa dikembangkan pada pertemuan selanjutnya.
2. Aktifkan ekstensi PHP `pdo_mysql`. Atur variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` pada lingkungan proses PHP. `.env.example` adalah contoh konfigurasi, bukan file yang otomatis dimuat.
3. Jika provider memerlukan CA TLS, isi `DB_SSL_CA` dengan path sertifikat atau isi PEM.
4. Atur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` (minimal 10 karakter) sebelum akses pertama agar admin awal dibuat. Hapus variabel bootstrap ini setelah akun admin dibuat.

## Deploy ke Vercel

Project memakai PHP asli dengan Docker/FrankenPHP, bukan mengubah backend menjadi JavaScript.

1. Ekstrak ZIP, push isi folder project ke repository GitHub baru.
2. Siapkan MySQL eksternal yang dapat diakses Vercel. Import skema dan atur environment variables melalui Settings > Environment Variables (lihat `.env.example`). Gunakan database terpisah untuk tiap pertemuan.
3. Import repository di Vercel. Pilih Framework Preset **Container**. `Dockerfile.vercel` menyiapkan PHP 8.4 dan ekstensi PDO MySQL; `Caddyfile` menjalankan server HTTP pada port yang diberikan Vercel. Tidak perlu mengatur output directory.
4. Deploy. Alternatif CLI: `npx vercel@latest login`, kemudian `npx vercel@latest deploy --prod`. Fitur Container harus tersedia pada akun Vercel. Cek log build serta coba pendaftaran dan akses database setelah deploy.

Jika akun belum mendukung Container, tersedia `vercel.community.json` sebagai opsi lama. Hapus `Dockerfile.vercel`, ubah nama file tersebut menjadi `vercel.json`, pilih Other dan Node.js 22.x. Runtime `vercel-php@0.8.0` merupakan runtime komunitas yang sudah diarsipkan; tidak dijamin tetap berfungsi.

Deployment aktual belum diuji karena tidak tersedia akun Vercel, Docker daemon, dan MySQL eksternal di lingkungan pengujian. Mode JSON hanya untuk latihan lokal.

## Struktur file

- `api/index.php` — alur request, form, dan halaman.
- `api/store.php` — akses MySQL dan penyimpanan latihan lokal.
- `api/style.php` — CSS tampilan.
- `api/stage.php` — batas fitur pertemuan.
- `database/schema.sql` — struktur tabel dan data jurusan awal.
- `Dockerfile.vercel`, `Caddyfile`, `public/index.php` — konfigurasi deployment Container.

## Pengujian lokal

Pengujian HTTP menggunakan PHP 8.4 dan penyimpanan JSON: halaman utama, tambah/edit/hapus data, registrasi/login, pembatasan akses berhasil. MySQL dan deployment Vercel belum diuji.
