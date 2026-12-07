# Pertemuan 12 — Upload pas foto pendaftaran

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Pada pertemuan ini formulir PPDB ditambah pas foto 3 × 4 sebagai pelengkap biodata. Foto dapat dilihat kembali di halaman status dan daftar pendaftar.

## Langkah pengerjaan

1. Tambahkan kolom `foto` dan `foto_mime` pada tabel `calon_siswa`. Skema lengkap sudah tersedia.
2. Form menggunakan `enctype="multipart/form-data"` agar file dapat dikirim bersama biodata.
3. PHP memeriksa `$_FILES`, ukuran maksimum 1 MB, dan tipe gambar sebenarnya dengan `getimagesize()`. JPEG dan PNG diterima.
4. Foto disimpan dalam bentuk base64 pada MySQL. Cara ini dipilih karena folder upload lokal di Vercel tidak permanen.
5. Endpoint `/?p=foto&id=...` mengembalikan gambar setelah mengecek hak akses. Saat edit, foto lama dipertahankan apabila tidak ada file baru.

## Hasil

Foto tampil dengan rasio tampilan 3:4. File asli tidak dipotong atau diubah ukurannya. Form menolak file kosong pada pendaftaran baru, file bukan gambar, dan file lebih dari 1 MB.

## Menjalankan project

PHP 8.2+ diperlukan. Jalankan dari root repository:

```bash
php -S localhost:8000 api/index.php
```

Buka `http://localhost:8000`. Tanpa konfigurasi MySQL, mode latihan lokal memakai file JSON di direktori sementara. Mode tersebut bukan pengganti pengujian MySQL dan tidak digunakan pada Vercel. Untuk memilih lokasi data lokal, atur `LOCAL_DATA_FILE` ke path di luar repo. Jangan gunakan data pribadi sungguhan.

Akun admin khusus mode lokal: `admin@local.test` / `AdminLatihan123!`. Siswa membuat akun melalui menu Buat akun. Akun demo tidak otomatis dibuat pada Vercel atau ketika menggunakan MySQL.

### Menggunakan MySQL

1. Buat database terpisah untuk project ini (misalnya `ppdb_12`). Import `database/schema.sql` ke database itu. Skema disiapkan lengkap agar bisa dikembangkan pada pertemuan selanjutnya.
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

Pengujian HTTP menggunakan PHP 8.4 dan penyimpanan JSON: halaman utama, tambah/edit/hapus data, registrasi/login, pembatasan akses, verifikasi status, upload dan akses foto berhasil. MySQL dan deployment Vercel belum diuji.
