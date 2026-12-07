# Pertemuan 9 — Backend PHP dan CRUD sederhana

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Pada pertemuan ini dibuat aplikasi pendaftaran siswa sederhana untuk memahami pemrosesan form di sisi server. Halaman utama berisi menu pendaftaran dan jumlah siswa. Data yang dimasukkan terdiri dari nama, alamat, jenis kelamin, agama, dan sekolah asal.

## Langkah pengerjaan

1. Buat tabel `calon_siswa` menggunakan `database/schema.sql`. Kolom `id` menjadi primary key dengan auto increment.
2. Pada `api/store.php`, buat koneksi PDO ke MySQL. Fungsi `insert()`, `all()`, `update()`, dan `delete()` menangani operasi database.
3. Buat halaman daftar dan formulir di `api/index.php`. Form dikirim dengan POST; PHP memeriksa data sebelum menyimpannya.
4. Tambahkan tombol edit dan hapus pada tabel. Setelah operasi selesai, browser diarahkan kembali ke halaman daftar.

## Hasil

- Beranda: `/`
- Form pendaftaran: `/?p=daftar`
- Daftar siswa: `/?p=list`

Tahap ini belum memiliki login. Gunakan data siswa fiktif saja karena daftar dan aksi CRUD dapat diakses tanpa akun.

## Menjalankan project

PHP 8.2+ diperlukan. Jalankan dari root repository:

```bash
php -S localhost:8000 api/index.php
```

Buka `http://localhost:8000`. Tanpa konfigurasi MySQL, mode latihan lokal memakai file JSON di direktori sementara. Mode tersebut bukan pengganti pengujian MySQL dan tidak digunakan pada Vercel. Untuk memilih lokasi data lokal, atur `LOCAL_DATA_FILE` ke path di luar repo. Jangan gunakan data pribadi sungguhan.

### Menggunakan MySQL

1. Buat database terpisah untuk project ini (misalnya `ppdb_9`). Import `database/schema.sql` ke database itu. Skema disiapkan lengkap agar bisa dikembangkan pada pertemuan selanjutnya.
2. Aktifkan ekstensi PHP `pdo_mysql`. Atur variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` pada lingkungan proses PHP. `.env.example` adalah contoh konfigurasi, bukan file yang otomatis dimuat.
3. Jika provider memerlukan CA TLS, isi `DB_SSL_CA` dengan path sertifikat atau isi PEM.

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

Pengujian HTTP menggunakan PHP 8.4 dan penyimpanan JSON: halaman utama, tambah/edit/hapus data berhasil. MySQL dan deployment Vercel belum diuji.
