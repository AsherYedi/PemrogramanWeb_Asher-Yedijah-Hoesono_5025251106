# Pertemuan 9 — Backend PHP dan CRUD sederhana

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Pada pertemuan ini dibuat aplikasi pendaftaran siswa baru untuk memahami pemrosesan form di sisi server. Data disimpan di MySQL: nama, alamat, jenis kelamin, agama, dan sekolah asal. Aplikasi memiliki operasi tambah, lihat, ubah, hapus, dan pencarian.

## Langkah pengerjaan

1. Buat database `pendaftaran_siswa` dan tabel `calon_siswa` dengan `database/schema.sql`.
2. `config.php` berisi koneksi PDO, token CSRF, dan fungsi tampilan yang dipakai semua halaman.
3. `form-daftar.php` mengirim data ke `proses-pendaftaran.php`. Data divalidasi lalu disimpan dengan prepared statement.
4. `list-siswa.php` menampilkan data dan pencarian. Tombol Edit membuka `form-edit.php`, yang disimpan oleh `proses-edit.php`.
5. `hapus.php` hanya menerima POST dengan token CSRF, jadi data tidak terhapus hanya karena sebuah tautan dibuka.

## Struktur folder

```text
pendaftaran-siswa/
  config.php                 # koneksi database, CSRF, dan tampilan umum
  form-daftar.php            # formulir pendaftaran
  form-edit.php              # formulir edit
  hapus.php                  # menghapus data (POST)
  index.php                  # halaman depan
  list-siswa.php             # daftar siswa, pencarian, tombol edit dan hapus
  proses-edit.php            # menyimpan perubahan
  proses-pendaftaran.php     # menyimpan pendaftaran baru
  style.css                  # tampilan
  database/
    schema.sql               # struktur tabel dan data awal
```

## Menjalankan project

Syarat: PHP 8.2+ dengan ekstensi `pdo_mysql` (bawaan XAMPP sudah lengkap), serta MySQL atau MariaDB.

**Dengan XAMPP**

1. Salin folder `pendaftaran-siswa` ke `C:\xampp\htdocs\`, lalu jalankan Apache dan MySQL.
2. Buka phpMyAdmin, buat database `pendaftaran_siswa`, pilih database itu, lalu import `database/schema.sql`.
3. Buka `http://localhost/pendaftaran-siswa/`.

**Tanpa Apache (server bawaan PHP)**

Jalankan dari folder `Pertemuan 9`:

```powershell
mysql -u root -e "CREATE DATABASE pendaftaran_siswa CHARACTER SET utf8mb4"
Get-Content pendaftaran-siswa\database\schema.sql | mysql -u root pendaftaran_siswa
cd pendaftaran-siswa
php -S localhost:8000
```

Buka `http://localhost:8000`. Koneksi bawaan: `localhost`, user `root`, tanpa password. Ubah dengan variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` jika berbeda.

## Tampilan

Tangkapan layar diambil dari aplikasi lokal dengan MySQL (MariaDB). Semua data di dalamnya fiktif.

### Beranda sebelum ada data

![Beranda sebelum ada data](docs/01-beranda-kosong.png)

### Formulir pendaftaran

![Formulir pendaftaran](docs/02-form-pendaftaran.png)

### Beranda dengan jumlah siswa terdaftar

![Beranda dengan jumlah siswa terdaftar](docs/03-beranda-jumlah-siswa.png)

### Daftar siswa dengan tombol Edit dan Hapus

![Daftar siswa dengan tombol Edit dan Hapus](docs/04-daftar-siswa.png)

### Formulir edit data siswa

![Formulir edit data siswa](docs/05-form-edit.png)

### Pencarian nama atau sekolah

![Pencarian nama atau sekolah](docs/06-pencarian.png)

### Tampilan mobile daftar siswa

![Tampilan mobile daftar siswa](docs/07-daftar-siswa-mobile.png)

## Pengujian lokal

Diuji dengan PHP 8.4 dan MariaDB 11.8 di `localhost`: tambah, edit, hapus, pencarian, validasi, escape XSS, dan penolakan hapus tanpa token CSRF. Pengujian memakai permintaan HTTP otomatis dan Chrome. Aplikasi tidak dideploy.
