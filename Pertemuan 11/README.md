# Pertemuan 11 — CRUD pendaftaran dan verifikasi

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Admin sekarang dapat menambah, mengubah, menghapus, dan memverifikasi data pendaftar, serta melihat laporan ringkas. Siswa hanya dapat mengubah biodata selama statusnya masih Menunggu.

## Langkah pengerjaan

1. `admin/pendaftar.php` mendapat tombol Edit, Hapus, dan pilihan verifikasi (Menunggu, Diterima, Ditolak). Semuanya POST dengan token CSRF.
2. `admin/pendaftar_form.php` dipakai admin untuk menambah atau mengubah pendaftar. Aturan validasinya sama dengan formulir siswa karena memakai `simpan_biodata()` di `includes/siswa.php`.
3. Aksi di dalam halaman dicek dengan `boleh('verifikasi')` dan `boleh('kelola_pendaftar')` dari tabel `AKSI` di `includes/rbac.php`.
4. Setelah diverifikasi, `siswa/biodata.php` menolak perubahan dari siswa.
5. `admin/laporan.php` menampilkan jumlah pendaftar per status dan tabel ringkasnya.

## Struktur folder

```text
ppdb-smk/
  index.php                  # halaman depan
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
    schema.sql               # struktur tabel dan data awal
  includes/
    auth.php                 # session, token CSRF, pengecekan akses
    footer.php               # penutup halaman
    form_biodata.php         # isian formulir biodata
    header.php               # kepala halaman dan menu sesuai role
    rbac.php                 # daftar halaman dan role yang boleh masuk
    siswa.php                # query dan validasi biodata
  siswa/
    biodata.php              # isi dan ubah biodata
    dashboard.php            # dashboard siswa
    status.php               # status pendaftaran
```

## Menjalankan project

Syarat: PHP 8.2+ dengan ekstensi `pdo_mysql` (bawaan XAMPP sudah lengkap), serta MySQL atau MariaDB.

**Dengan XAMPP**

1. Salin folder `ppdb-smk` ke `C:\xampp\htdocs\`, lalu jalankan Apache dan MySQL.
2. Buka phpMyAdmin, buat database `ppdb_smk`, pilih database itu, lalu import `database/schema.sql`.
3. Buka `http://localhost/ppdb-smk/`.

**Tanpa Apache (server bawaan PHP)**

Jalankan dari folder `Pertemuan 11`:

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

### Tampilan mobile dashboard siswa

![Tampilan mobile dashboard siswa](docs/27-dashboard-siswa-mobile.png)

## Pengujian lokal

Diuji dengan PHP 8.4 dan MariaDB 11.8 di `localhost`: CRUD admin, verifikasi, penguncian biodata, laporan, dan hak akses. Pengujian memakai permintaan HTTP otomatis dan Chrome. Aplikasi tidak dideploy.
