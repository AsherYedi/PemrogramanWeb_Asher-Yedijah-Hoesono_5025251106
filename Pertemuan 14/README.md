# Pertemuan 14 — Laporan dan bukti pendaftaran PDF

**Nama:** Asher Yedijah Hoesono  
**NRP:** 5025251106  
**Kelas:** Pemrograman Web (B)

Tahap terakhir menambah dua dokumen PDF dengan FPDF: laporan seluruh pendaftar untuk admin dan pengurus, serta bukti pendaftaran bergambar pas foto untuk siswa.

## Langkah pengerjaan

1. Salin FPDF ke `libs/fpdf/` (file `fpdf.php` dan folder `font`). `includes/pdf.php` berisi kelas turunan FPDF dengan kop sekolah, nomor halaman, dan tabel.
2. `admin/laporan_pdf.php` membuat laporan landscape: nomor, nama, sekolah asal, jurusan, status. Header tabel diulang di tiap halaman.
3. `siswa/bukti_pdf.php` hanya mengambil data milik akun yang sedang login, lalu mencetak biodata dan pas foto 3 × 4.
4. Parameter `download=1` mengubah respons dari tampil di browser menjadi unduhan.

## Struktur folder

```text
ppdb-smk/
  index.php                  # halaman depan
  lihat-foto.php             # menampilkan foto setelah cek hak akses
  admin/
    dashboard.php            # dashboard petugas
    jurusan.php              # kelola jurusan
    laporan.php              # laporan pendaftar
    laporan_pdf.php          # laporan pendaftar PDF
    pendaftar.php            # daftar pendaftar
    pendaftar_form.php       # tambah dan edit pendaftar oleh admin
    users.php                # manajemen pengguna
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
    pdf.php                  # pembuat PDF (laporan dan bukti)
    rbac.php                 # daftar halaman dan role yang boleh masuk
    siswa.php                # query dan validasi biodata
    upload.php               # validasi dan penyimpanan pas foto
  libs/
    fpdf/                    # library FPDF 1.86 dan font bawaannya
  siswa/
    biodata.php              # isi dan ubah biodata
    bukti_pdf.php            # bukti pendaftaran PDF
    dashboard.php            # dashboard siswa
    status.php               # status pendaftaran
  uploads/
    .htaccess                # menutup akses langsung ke folder foto
    foto/                    # tempat foto yang diunggah
```

## Hak akses

| Halaman atau aksi | Admin | Pegawai | Pengurus | Siswa |
|---|---|---|---|---|
| Dashboard petugas, daftar pendaftar, laporan | Ya | Ya | Ya | Tidak |
| Verifikasi status | Ya | Ya | Tidak | Tidak |
| Tambah, edit, hapus pendaftar | Ya | Tidak | Tidak | Tidak |
| Jurusan dan manajemen pengguna | Ya | Tidak | Tidak | Tidak |
| Laporan PDF | Ya | Tidak | Ya | Tidak |
| Biodata, status, bukti PDF | Tidak | Tidak | Tidak | Ya |

## Menjalankan project

Syarat: PHP 8.2+ dengan ekstensi `pdo_mysql` (bawaan XAMPP sudah lengkap), serta MySQL atau MariaDB.

**Dengan XAMPP**

1. Salin folder `ppdb-smk` ke `C:\xampp\htdocs\`, lalu jalankan Apache dan MySQL.
2. Buka phpMyAdmin, buat database `ppdb_smk`, pilih database itu, lalu import `database/schema.sql`.
   Struktur database sama dengan Pertemuan 13.
3. Buka `http://localhost/ppdb-smk/`.

**Tanpa Apache (server bawaan PHP)**

Jalankan dari folder `Pertemuan 14`:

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

### Manajemen pengguna: ubah role dan status akun

![Manajemen pengguna: ubah role dan status akun](docs/18-manajemen-pengguna.png)

### Dashboard pegawai

![Dashboard pegawai](docs/19-dashboard-pegawai.png)

### Pegawai dapat memverifikasi, tetapi tidak dapat mengedit atau menghapus

![Pegawai dapat memverifikasi, tetapi tidak dapat mengedit atau menghapus](docs/20-pendaftar-pegawai.png)

### Pegawai tidak boleh mengelola pengguna (403)

![Pegawai tidak boleh mengelola pengguna (403)](docs/21-pegawai-ditolak-pengguna.png)

### Pengurus hanya dapat melihat pendaftar

![Pengurus hanya dapat melihat pendaftar](docs/22-pendaftar-pengurus.png)

### Status siswa dengan tombol bukti PDF

![Status siswa dengan tombol bukti PDF](docs/23-status-tombol-pdf.png)

### Laporan dengan tombol Lihat dan Unduh PDF

![Laporan dengan tombol Lihat dan Unduh PDF](docs/24-laporan-tombol-pdf.png)

### Laporan pendaftar dalam PDF

![Laporan pendaftar dalam PDF](docs/25-laporan-pdf.png)

### Bukti pendaftaran dalam PDF

![Bukti pendaftaran dalam PDF](docs/26-bukti-pdf.png)

### Tampilan mobile dashboard siswa

![Tampilan mobile dashboard siswa](docs/27-dashboard-siswa-mobile.png)

## Pengujian lokal

Diuji dengan PHP 8.4 dan MariaDB 11.8 di `localhost`: laporan dan bukti PDF, unduhan, dan pembatasan akses PDF. Contoh PDF hasil pengujian ada di `docs/contoh-laporan-ppdb.pdf` dan `docs/contoh-bukti-ppdb.pdf`. Pengujian memakai permintaan HTTP otomatis dan Chrome. Aplikasi tidak dideploy.
