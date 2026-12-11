# Pertemuan 12 — Upload pas foto pendaftaran

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Formulir biodata ditambah pas foto 3 × 4. Foto disimpan di folder `uploads/foto` dengan nama acak, dan hanya ditampilkan kepada pemilik atau petugas melalui `lihat-foto.php`.

## Langkah pengerjaan

1. Tambahkan kolom `foto` pada `calon_siswa` (lihat `database/perubahan_db.sql`).
2. Form memakai `enctype="multipart/form-data"`. `includes/upload.php` menolak file kosong, lebih dari 1 MB, dan file yang isinya bukan JPEG atau PNG (dicek dengan `getimagesize()`, bukan dari ekstensi).
3. File disimpan dengan nama acak di `uploads/foto/`. Nama itulah yang dicatat di database, dan foto lama dihapus saat diganti atau saat pendaftar dihapus.
4. `lihat-foto.php?id=...` mengirim gambar hanya kepada pemilik atau petugas. `uploads/.htaccess` menutup akses langsung ke folder pada Apache.
5. Foto tampil di daftar pendaftar dan halaman status.

## Struktur folder

```text
ppdb-smk/
  index.php                  # halaman depan
  lihat-foto.php             # menampilkan foto setelah cek hak akses
  admin/
    dashboard.php            # dashboard petugas
    jurusan.php              # kelola jurusan
    laporan.php              # laporan pendaftar
    pendaftar.php            # daftar pendaftar
    pendaftar_form.php       # tambah dan edit pendaftar oleh admin
  assets/
    css/style.css            # tampilan
  auth/
    login.php                # masuk
    logout.php               # keluar (POST)
    register.php             # buat akun siswa
  config/
    database.php             # koneksi PDO dan `BASE_URL`
  database/
    perubahan_db.sql         # perubahan dari pertemuan sebelumnya
    schema.sql               # struktur tabel dan data awal
  includes/
    auth.php                 # session, token CSRF, pengecekan akses
    footer.php               # penutup halaman
    form_biodata.php         # isian formulir biodata
    header.php               # kepala halaman dan menu sesuai role
    rbac.php                 # daftar halaman dan role yang boleh masuk
    siswa.php                # query dan validasi biodata
    upload.php               # validasi dan penyimpanan pas foto
  siswa/
    biodata.php              # isi dan ubah biodata
    dashboard.php            # dashboard siswa
    status.php               # status pendaftaran
  uploads/
    .htaccess                # menutup akses langsung ke folder foto
    foto/                    # tempat foto yang diunggah
```

## Menjalankan project

Syarat: PHP 8.2+ dengan ekstensi `pdo_mysql` (bawaan XAMPP sudah lengkap), serta MySQL atau MariaDB.

**Dengan XAMPP**

1. Salin folder `ppdb-smk` ke `C:\xampp\htdocs\`, lalu jalankan Apache dan MySQL.
2. Buka phpMyAdmin, buat database `ppdb_smk`, pilih database itu, lalu import `database/schema.sql`.
   Jika sudah punya database dari pertemuan sebelumnya, cukup jalankan `database/perubahan_db.sql`.
3. Buka `http://localhost/ppdb-smk/`.

**Tanpa Apache (server bawaan PHP)**

Jalankan dari folder `Pertemuan 12`:

```powershell
mysql -u root -e "CREATE DATABASE ppdb_smk CHARACTER SET utf8mb4"
Get-Content ppdb-smk\database\schema.sql | mysql -u root ppdb_smk
cd ppdb-smk
php -S localhost:8000
```

Buka `http://localhost:8000`. Koneksi bawaan: `localhost`, user `root`, tanpa password. Ubah dengan variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` jika berbeda.

Akun admin latihan dibuat oleh `database/schema.sql`: `admin@local.test` / `AdminLatihan123!`. Ganti password ini jika project dipakai di luar latihan. Siswa membuat akun sendiri lewat menu Buat akun.

## Tampilan

Tangkapan layar diambil dari aplikasi lokal dengan MySQL (MariaDB). Semua data di dalamnya fiktif.

### Beranda portal

![Beranda portal](docs/01-beranda.png)

### Buat akun siswa

![Buat akun siswa](docs/02-register.png)

### Halaman masuk

![Halaman masuk](docs/03-login.png)

### Dashboard siswa yang belum mengisi biodata

![Dashboard siswa yang belum mengisi biodata](docs/04-dashboard-siswa-baru.png)

### Formulir biodata dengan pilihan jurusan

![Formulir biodata dengan pilihan jurusan](docs/05-form-biodata-kosong.png)

### Status pendaftaran: Menunggu

![Status pendaftaran: Menunggu](docs/06-status-menunggu.png)

### Dashboard admin berisi ringkasan jumlah pendaftar

![Dashboard admin berisi ringkasan jumlah pendaftar](docs/07-dashboard-admin.png)

### Kelola jurusan (admin)

![Kelola jurusan (admin)](docs/08-jurusan-admin.png)

### Daftar pendaftar (admin)

![Daftar pendaftar (admin)](docs/09-daftar-pendaftar-admin.png)

### Siswa tidak boleh membuka daftar pendaftar (403)

![Siswa tidak boleh membuka daftar pendaftar (403)](docs/10-akses-ditolak-siswa.png)

### Admin menambah, mengedit, menghapus, dan memverifikasi pendaftar

![Admin menambah, mengedit, menghapus, dan memverifikasi pendaftar](docs/11-verifikasi-status.png)

### Admin mengedit data pendaftar

![Admin mengedit data pendaftar](docs/12-form-edit-admin.png)

### Status pendaftaran: Diterima

![Status pendaftaran: Diterima](docs/13-status-diterima.png)

### Halaman laporan pendaftar

![Halaman laporan pendaftar](docs/14-laporan.png)

### Biodata tidak dapat diubah setelah diverifikasi

![Biodata tidak dapat diubah setelah diverifikasi](docs/15-edit-terkunci.png)

### Formulir biodata dengan upload pas foto

![Formulir biodata dengan upload pas foto](docs/16-form-biodata-foto.png)

### Upload file bukan gambar ditolak

![Upload file bukan gambar ditolak](docs/17-upload-ditolak.png)

### Tampilan mobile dashboard siswa

![Tampilan mobile dashboard siswa](docs/27-dashboard-siswa-mobile.png)

## Pengujian lokal

Diuji dengan PHP 8.4 dan MariaDB 11.8 di `localhost`: upload foto (file palsu, lebih dari 1 MB, dan penggantian), akses foto per role, serta penghapusan file. Pengujian memakai permintaan HTTP otomatis dan Chrome. Aplikasi tidak dideploy.
