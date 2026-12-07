# Pertemuan 14 — Laporan dan bukti pendaftaran PDF

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Pada tahap terakhir portal PPDB ditambah dua dokumen PDF: laporan seluruh pendaftar untuk admin/pengurus dan bukti pendaftaran untuk siswa. Keduanya mengambil data yang sudah ada di database.

## Langkah pengerjaan

1. Tambahkan dependensi `setasign/fpdf` melalui Composer. File `api/pdf.php` membuat dokumen, judul sekolah, isi dan tanggal cetak.
2. Pada laporan, data pendaftar diambil dari tabel `calon_siswa` dan nama jurusan dari tabel `jurusan`. Dokumen mencantumkan jumlah siswa, nama, sekolah, jurusan, dan status.
3. Pada bukti pendaftaran, sistem hanya mengambil data milik akun siswa yang login.
4. Tambahkan pilihan lihat atau unduh PDF pada halaman laporan dan status. Parameter `download=1` mengubah respons menjadi attachment.

## Hasil

- Admin/pengurus: `/?p=laporan-pdf` untuk membuka laporan.
- Siswa: `/?p=bukti-pdf` untuk membuka bukti pendaftaran.
- Kedua dokumen dapat diunduh melalui tombol Unduh PDF.

Jika Composer belum tersedia, renderer PDF sederhana bawaan proyek dipakai untuk uji lokal. Jalankan `composer install` untuk menggunakan FPDF seperti materi. Laporan berbentuk daftar, bukan salinan tabel contoh blog.

## Menjalankan project

PHP 8.2+ diperlukan. Jalankan dari root repository:

```bash
composer install  # untuk FPDF; boleh dilewati untuk mencoba renderer dasar
php -S localhost:8000 api/index.php
```

Buka `http://localhost:8000`. Tanpa konfigurasi MySQL, mode latihan lokal memakai file JSON di direktori sementara. Mode tersebut bukan pengganti pengujian MySQL dan tidak digunakan pada Vercel. Untuk memilih lokasi data lokal, atur `LOCAL_DATA_FILE` ke path di luar repo. Jangan gunakan data pribadi sungguhan.

Akun admin khusus mode lokal: `admin@local.test` / `AdminLatihan123!`. Siswa membuat akun melalui menu Buat akun. Akun demo tidak otomatis dibuat pada Vercel atau ketika menggunakan MySQL.

### Menggunakan MySQL

1. Buat database terpisah untuk project ini (misalnya `ppdb_14`). Import `database/schema.sql` ke database itu. Skema disiapkan lengkap agar bisa dikembangkan pada pertemuan selanjutnya.
2. Aktifkan ekstensi PHP `pdo_mysql`. Atur variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` pada lingkungan proses PHP. `.env.example` adalah contoh konfigurasi, bukan file yang otomatis dimuat.
3. Jika provider memerlukan CA TLS, isi `DB_SSL_CA` dengan path sertifikat atau isi PEM.
4. Atur `ADMIN_EMAIL` dan `ADMIN_PASSWORD` (minimal 10 karakter) sebelum akses pertama agar admin awal dibuat. Hapus variabel bootstrap ini setelah akun admin dibuat.

## Deploy ke Vercel

Project memakai PHP asli dengan Docker/FrankenPHP, bukan mengubah backend menjadi JavaScript.

1. Ekstrak ZIP, push isi folder project ke repository GitHub baru.
2. Siapkan MySQL eksternal yang dapat diakses Vercel. Import skema dan atur environment variables melalui Settings > Environment Variables (lihat `.env.example`). Gunakan database terpisah untuk tiap pertemuan.
3. Import repository di Vercel. Pilih Framework Preset **Container**. `Dockerfile.vercel` menyiapkan PHP 8.4 dan ekstensi PDO MySQL; `Caddyfile` menjalankan server HTTP pada port yang diberikan Vercel. Tidak perlu mengatur output directory.
4. Deploy. Alternatif CLI: `npx vercel@latest login`, kemudian `npx vercel@latest deploy --prod`. Fitur Container harus tersedia pada akun Vercel. Cek log build serta coba pendaftaran dan akses database setelah deploy.

Pada pertemuan 14, Docker juga memasang ekstensi GD dan dependensi FPDF dengan Composer.

Deployment aktual belum diuji karena tidak tersedia akun Vercel, Docker daemon, dan MySQL eksternal di lingkungan pengujian. Mode JSON hanya untuk latihan lokal.

## Struktur file

- `api/index.php` — alur request, form, dan halaman.
- `api/store.php` — akses MySQL dan penyimpanan latihan lokal.
- `api/style.php` — CSS tampilan.
- `api/stage.php` — batas fitur pertemuan.
- `database/schema.sql` — struktur tabel dan data jurusan awal.
- `Dockerfile.vercel`, `Caddyfile`, `public/index.php` — konfigurasi deployment Container.
- `api/pdf.php` — pembuatan laporan dan bukti PDF.

## Pengujian lokal

Pengujian HTTP menggunakan PHP 8.4 dan penyimpanan JSON: halaman utama, tambah/edit/hapus data, registrasi/login, pembatasan akses, verifikasi status, upload dan akses foto, perubahan role pengguna, ekspor dua PDF menggunakan renderer dasar berhasil. MySQL, FPDF melalui Composer dan deployment Vercel belum diuji.
