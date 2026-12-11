# Pertemuan 10 — PPDB dengan MySQL dan login

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Aplikasi pendaftaran dikembangkan menjadi portal PPDB SMK Harapan. Calon siswa membuat akun, masuk, mengisi biodata dan memilih jurusan. Admin melihat pendaftar dan mengelola daftar jurusan. Semua data tersimpan di tiga tabel MySQL yang saling berelasi.

## Langkah pengerjaan

1. Buat tabel `users`, `jurusan`, dan `calon_siswa` dengan `database/schema.sql`. Admin latihan dibuat oleh file itu.
2. `auth/register.php` menyimpan akun siswa dengan `password_hash()`. `auth/login.php` memeriksa `password_verify()` dan memulai session baru.
3. `includes/rbac.php` mendaftar halaman beserta role yang boleh membukanya. `require_akses()` memeriksa daftar itu di awal setiap halaman, dan menu dibuat dari daftar yang sama.
4. Siswa mengisi biodata di `siswa/biodata.php` dan melihat hasilnya di `siswa/status.php`. Satu akun hanya punya satu pendaftaran.
5. Admin melihat pendaftar di `admin/pendaftar.php` dan mengelola jurusan di `admin/jurusan.php`. Jurusan yang sudah dipilih pendaftar tidak dapat dihapus.

## Struktur folder

```text
ppdb-smk/
  index.php                  # halaman depan
  admin/
    dashboard.php            # dashboard petugas
    jurusan.php              # kelola jurusan
    pendaftar.php            # daftar pendaftar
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

Jalankan dari folder `Pertemuan 10`:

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

### Tampilan mobile dashboard siswa

![Tampilan mobile dashboard siswa](docs/27-dashboard-siswa-mobile.png)

## Pengujian lokal

Diuji dengan PHP 8.4 dan MariaDB 11.8 di `localhost`: registrasi, login, role admin dan siswa, biodata, jurusan, dan penolakan akses. Pengujian memakai permintaan HTTP otomatis dan Chrome. Aplikasi tidak dideploy.
