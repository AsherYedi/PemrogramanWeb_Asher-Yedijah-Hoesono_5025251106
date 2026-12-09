# EAS Pemrograman Web (B) — AmbaCare Clinic

Nama: Asher Yedijah Hoesono  
NRP: 5025251106  
Kelas: Pemrograman Web (B)

## Anggota kelompok

| Nama                         | NRP        | Kontribusi                                      |
| ---------------------------- | ---------- | ----------------------------------------------- |
| Asher Yedijah Hoesono        | 5025251106 | Desain antarmuka di Figma dan pengembangan kode |
| Nabil Khairie                | 5025251066 | Pengembangan kode dan deployment                |
| Benedictus Imanuel Wicaksono | 5025251039 | Penyusunan PRD dan pengembangan kode            |

## 1. Gambaran proyek

AmbaCare Clinic adalah sistem informasi berbasis web untuk membantu kegiatan administrasi klinik rawat jalan. Sistem ini dibuat agar data pasien, dokter, jadwal praktik, dan kunjungan dapat dikelola melalui satu aplikasi. Identitas klinik mengusung konsep Klinik Inklusif dengan slogan “Sehatmu adalah kepedulianku”.

Sebelum pemeriksaan dimulai, petugas perlu mengetahui identitas pasien, jadwal dokter yang tersedia, serta sisa kuota pelayanan. Karena itu, sistem menghubungkan pendaftaran pasien dengan jadwal praktik dan penerbitan nomor antrean. Target perancangannya adalah proses pendaftaran hingga nomor antrean terbit dapat dilakukan dalam waktu kurang dari dua menit. Angka tersebut merupakan sasaran desain, bukan hasil pengujian waktu yang dilampirkan di laporan ini.

Ruang lingkup proyek mencakup administrasi pasien dan pencatatan pemeriksaan dasar, termasuk keluhan, diagnosis, tindakan, golongan darah, serta riwayat alergi. Modul pembayaran, apotek, dan akun pasien tidak termasuk dalam cakupan EAS ini.

## 2. Teknologi dan struktur aplikasi

Aplikasi menggunakan PHP native dengan arsitektur monolitik. Setiap halaman ditangani oleh berkas PHP sesuai modulnya, sementara fungsi yang dipakai bersama ditempatkan di direktori `app/`. Dengan struktur ini, aplikasi dapat dijalankan pada server lokal tanpa proses kompilasi aset atau pemasangan framework tambahan.

| Bagian           | Teknologi                                            |
| ---------------- | ---------------------------------------------------- |
| Antarmuka        | HTML5, CSS3, Bootstrap 5.3.3, Bootstrap Icons 1.11.3 |
| Desain UI        | Figma; tipografi DM Sans dan Manrope                 |
| Interaksi        | JavaScript native                                    |
| Backend          | PHP 8.0 atau lebih baru                              |
| Basis data       | MySQL/MariaDB, InnoDB, utf8mb4                       |
| Akses basis data | PDO dengan prepared statement                        |
| Server lokal     | Apache (XAMPP), zona waktu Asia/Jakarta              |

Pengaturan warna dan komponen antarmuka dipusatkan pada `assets/css/app.css`. Formulir mengikuti pola Post/Redirect/Get agar refresh halaman tidak mengirim ulang formulir. Pemeriksaan sesi, peran pengguna, koneksi basis data, dan fungsi pembantu dipisahkan dari halaman tampilan.

## 3. Pengguna dan hak akses

Pengunjung umum dapat melihat informasi klinik dan jadwal dokter aktif tanpa akun. Untuk melakukan pengelolaan data internal, pengguna harus masuk sebagai petugas pendaftaran atau administrator.

| Fitur                     | Publik | Petugas             | Admin                      |
| ------------------------- | ------ | ------------------- | -------------------------- |
| Beranda dan jadwal publik | Lihat  | Lihat               | Lihat                      |
| Dashboard                 | —      | Lihat               | Lihat                      |
| Pasien                    | —      | Lihat, tambah, ubah | Lihat, tambah, ubah, hapus |
| Dokter                    | —      | Lihat               | CRUD                       |
| Jadwal praktik            | —      | Lihat               | CRUD                       |
| Kunjungan                 | —      | CRUD sesuai status  | CRUD sesuai status         |
| Kata sandi sendiri        | —      | Ubah                | Ubah                       |

Hak akses tidak hanya dibedakan melalui tampilan menu. Berdasarkan rancangan implementasi kelompok, pemeriksaan peran juga dilakukan di sisi PHP sebelum operasi dijalankan.

## 4. Alur penggunaan dan fitur

### Beranda dan dashboard

Beranda menyediakan informasi layanan klinik, jadwal praktik aktif, serta nomor darurat 119 dan 112. Setelah autentikasi, petugas atau administrator dapat melihat ringkasan operasional melalui dashboard, termasuk jumlah pasien, dokter aktif, jadwal praktik hari ini, dan kunjungan aktif.

### Pasien

Modul pasien menyimpan NIK, nama, tanggal lahir, jenis kelamin, nomor telepon, alamat, golongan darah, dan alergi. Nomor rekam medis dibentuk dari ID pasien dengan awalan `RM` dan enam digit angka, sedangkan usia dihitung dari tanggal lahir. Halaman detail memuat riwayat kunjungan. Daftar pasien dapat dicari dan ditampilkan secara bertahap melalui paginasi.

### Dokter dan jadwal praktik

Administrator mengelola nomor SIP, spesialisasi, kontak, dan status keaktifan dokter. Setiap dokter dapat mempunyai beberapa sesi praktik yang mencatat hari, jam mulai, jam selesai, ruangan, serta kuota. Dokter yang dinonaktifkan tidak ditawarkan pada pendaftaran kunjungan baru maupun jadwal publik.

### Kunjungan dan pemeriksaan

Petugas mencari pasien, memilih tanggal, menentukan sesi dokter yang sesuai, dan mengisi keluhan awal. Aplikasi menerbitkan nomor antrean dan menyimpan kunjungan dengan status `menunggu`. Saat pemeriksaan dimulai, status berubah menjadi `diperiksa`. Diagnosis dan tindakan dicatat sebelum kunjungan diselesaikan. Informasi alergi ditampilkan agar mudah terlihat pada halaman pemeriksaan.

Alur status:

```text
menunggu ──> diperiksa ──> selesai
    │            │
    └────────────┴──────> batal
```

Pencarian, penyaringan kategori, dan paginasi sepuluh baris per halaman membantu pengguna menemukan data pada modul pengelolaan.

## 5. Aturan bisnis

Validasi pada sistem dirancang untuk menjaga hubungan antara data dan proses pelayanan:

- Jadwal dokter pada hari yang sama tidak boleh bertumpang tindih. Jam selesai harus lebih besar dari jam mulai, dan kuota sesi berada pada rentang 1–100 pasien.
- Apabila jadwal sudah memiliki riwayat kunjungan, dokter dan hari praktik tidak dapat diganti pada jadwal tersebut.
- Pendaftaran baru hanya dapat menggunakan tanggal hari ini atau sesudahnya, dengan hari yang cocok dengan jadwal praktik.
- Kunjungan aktif seorang pasien pada jadwal dan tanggal yang sama tidak boleh didaftarkan dua kali. Kunjungan yang tidak dibatalkan diperhitungkan terhadap kuota sesi.
- Nomor antrean diambil dari nomor terbesar untuk sesi dan tanggal terkait, kemudian ditambah satu. Nomor kunjungan batal tidak digunakan ulang selama rekamannya masih tersimpan.
- Kunjungan selesai dan batal tidak dapat diedit. Penghapusan hanya diperbolehkan pada status menunggu atau batal. Diagnosis wajib diisi untuk menyelesaikan pemeriksaan; pada status diperiksa perubahan dibatasi pada catatan keluhan, diagnosis, dan tindakan.
- NIK harus 16 digit, nomor telepon diawali 0 dan berjumlah 10–15 digit, nama minimal tiga karakter, tanggal lahir valid mulai tahun 1900, dan kata sandi baru minimal delapan karakter.

Validasi antarmuka menggunakan HTML dan JavaScript, tetapi setiap masukan diperiksa kembali oleh server.

## 6. Rancangan basis data

Basis data `ambacare_clinic` menggunakan lima tabel utama dengan relasi kunci asing. Pemisahan tabel dimaksudkan untuk mengurangi pengulangan data, misalnya informasi dokter pada kunjungan diperoleh melalui jadwal praktik, bukan disimpan lagi pada setiap transaksi.

| Tabel            | Isi                                           | Kunci dan relasi                                                   |
| ---------------- | --------------------------------------------- | ------------------------------------------------------------------ |
| `users`          | Akun administrator dan petugas                | `id`, `username` unik, `password_hash`, `role`                     |
| `dokter`         | Data tenaga medis                             | `id`, `no_sip` unik                                                |
| `pasien`         | Identitas dan informasi medis dasar           | `id`, `nik` unik                                                   |
| `jadwal_praktik` | Hari, jam, ruangan, kuota                     | `id`, `dokter_id` → `dokter.id`                                    |
| `kunjungan`      | Antrean, keluhan, diagnosis, tindakan, status | `id`, `pasien_id` → `pasien.id`, `jadwal_id` → `jadwal_praktik.id` |

```text
dokter (1) ────── (N) jadwal_praktik
                            │ 1
                            │
                            │ N
pasien (1) ────── (N) kunjungan
```

Kombinasi `dokter_id`, `hari`, dan `jam_mulai` pada tabel jadwal bersifat unik. Pemeriksaan nilai hari, jam, dan kuota dilakukan melalui constraint. Tabel kunjungan menggunakan unique key `(jadwal_id, tanggal, no_antrian)` untuk mencegah nomor antrean yang sama pada satu sesi. Relasi kunci asing membatasi penghapusan data induk yang masih digunakan oleh catatan kunjungan.

### Pendaftaran secara bersamaan

Pada proses `simpan_kunjungan()` di `app/kunjungan.php`, transaksi menggunakan `SELECT ... FOR UPDATE` untuk mengunci baris jadwal praktik selama pemeriksaan kuota dan penentuan nomor antrean berlangsung. Tujuannya agar dua petugas yang mendaftar pada sesi yang sama tidak membaca keadaan antrean lama secara bersamaan. Constraint unik pada tabel kunjungan menjadi lapisan pemeriksaan tambahan.

## 7. Keamanan aplikasi

| Aspek           | Mekanisme yang dijelaskan dalam dokumentasi implementasi          |
| --------------- | ----------------------------------------------------------------- |
| SQL injection   | PDO prepared statement dan emulasi query dinonaktifkan            |
| XSS             | Penyandian keluaran dinamis melalui `htmlspecialchars`            |
| CSRF            | Token acak 32 bita per sesi dan verifikasi pada permintaan POST   |
| Kata sandi      | Hash kata sandi menggunakan fungsi bawaan PHP                     |
| Sesi            | Regenerasi session ID setelah login, cookie HttpOnly dan SameSite |
| Otorisasi       | Pemeriksaan sesi dan peran pengguna di server                     |
| Berkas internal | `.htaccess` pada direktori `app/` dan `database/`                 |

## 8. Menjalankan aplikasi secara lokal

Petunjuk berikut berlaku apabila folder source code AmbaCare Clinic tersedia. Paket dokumentasi ini tidak menyertakan source code maupun dump SQL.

Struktur proyek berdasarkan dokumentasi kelompok:

```text
ambacare-clinic/
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── akun/password.php
├── pasien/       # daftar, form, detail, hapus
├── dokter/       # daftar, form, hapus
├── jadwal/       # daftar, form, hapus
├── kunjungan/    # daftar, form, pemeriksaan, hapus
├── app/          # config, bootstrap, helpers, kunjungan, layout
├── assets/       # css, js, img
└── database/ambacare_clinic.sql
```

1. Letakkan proyek di `C:\xampp\htdocs\ambacare-clinic`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` dan impor `database/ambacare_clinic.sql`.
4. Sesuaikan `BASE_URL`, `DB_DSN`, `DB_USER`, dan `DB_PASS` dalam `app/config.php` dengan konfigurasi lokal.
5. Buka `http://localhost/ambacare-clinic/`.

Akun demo untuk lingkungan lokal disediakan oleh skema awal proyek. Ganti kata sandi bawaan sebelum aplikasi digunakan di luar lingkungan pengembangan. Informasi deployment tidak dicantumkan karena URL hasil deployment tidak tersedia dalam bahan laporan.

## 9. Dokumentasi desain antarmuka

Desain Figma dibuat dengan pendekatan sederhana dan konsisten, dengan warna biru sebagai aksen utama. Halaman publik dipisahkan dari dashboard internal, dan navigasi pengelolaan data diletakkan pada sidebar. Rancangan mencakup 19 tampilan desktop dan mobile.

Gambar berikut merupakan dokumentasi desain UI kelompok, bukan bukti pengujian aplikasi yang berjalan. Pada aset desain terlampir, identitas antarmuka masih tertulis AkuCare; nama proyek dalam laporan EAS adalah AmbaCare Clinic.

### 1. Beranda publik

Menampilkan informasi layanan, jadwal praktik dokter, dan akses nomor darurat tanpa perlu masuk ke sistem.

![Beranda publik](images/01-beranda-publik.png)

### 2. Halaman masuk

Formulir autentikasi untuk administrator dan petugas pendaftaran. Rancangan juga memperlihatkan pesan kesalahan ketika kredensial tidak sesuai.

![Halaman masuk](images/02-login.png)

### 3. Dashboard

Ringkasan pasien, dokter aktif, jadwal hari ini, dan kunjungan, dilengkapi daftar antrean serta dokter yang bertugas.

![Dashboard](images/03-dashboard.png)

### 4. Daftar pasien

Tabel data pasien dengan pencarian dan akses menuju pengelolaan maupun rincian pasien.

![Daftar pasien](images/04-daftar-pasien.png)

### 5. Formulir pasien

Formulir untuk mengisi identitas, kontak, golongan darah, serta informasi alergi pasien.

![Formulir pasien](images/05-form-pasien.png)

### 6. Detail pasien

Informasi identitas dan medis dasar pasien beserta riwayat kunjungannya.

![Detail pasien](images/06-detail-pasien.png)

### 7. Daftar dokter

Daftar tenaga medis yang memuat nomor SIP, nama, spesialisasi, kontak, dan status keaktifan.

![Daftar dokter](images/07-daftar-dokter.png)

### 8. Formulir dokter

Administrator dapat mengisi data dokter dan menentukan status aktifnya.

![Formulir dokter](images/08-form-dokter.png)

### 9. Daftar jadwal praktik

Informasi sesi praktik, dokter, hari, jam layanan, ruangan, serta kuota pasien.

![Daftar jadwal praktik](images/09-daftar-jadwal.png)

### 10. Formulir jadwal praktik

Pengaturan sesi praktik dengan rancangan pesan validasi untuk masukan jadwal yang tidak sesuai.

![Formulir jadwal praktik](images/10-form-jadwal.png)

### 11. Daftar kunjungan

Daftar kunjungan dengan informasi antrean, pasien, jadwal, dan status layanan.

![Daftar kunjungan](images/11-daftar-kunjungan.png)

### 12. Formulir pendaftaran kunjungan

Petugas memilih pasien, tanggal dan jadwal praktik, kemudian mencatat keluhan awal.

![Formulir pendaftaran kunjungan](images/12-form-kunjungan.png)

### 13. Pemeriksaan — status menunggu

Menampilkan informasi kunjungan dan peringatan alergi sebelum pemeriksaan dimulai.

![Pemeriksaan — status menunggu](images/13-pemeriksaan-menunggu.png)

### 14. Pemeriksaan — status diperiksa

Formulir untuk mencatat diagnosis dan tindakan serta menyelesaikan atau membatalkan kunjungan.

![Pemeriksaan — status diperiksa](images/14-pemeriksaan-diperiksa.png)

### 15. Pengaturan kata sandi

Formulir penggantian kata sandi bagi pengguna yang telah masuk.

![Pengaturan kata sandi](images/15-ganti-password.png)

### 16. Konfirmasi hapus pasien

Dialog konfirmasi sebelum penghapusan data agar pengguna tidak menghapus data secara tidak sengaja.

![Konfirmasi hapus pasien](images/16-konfirmasi-hapus.png)

### 17. Beranda — tampilan mobile

Konten beranda disusun secara vertikal untuk layar ponsel.

<img src="images/17-mobile-beranda.png" alt="Beranda — tampilan mobile" width="280">

### 18. Daftar pasien — tampilan mobile

Rancangan daftar pasien pada layar sempit dengan kontrol pencarian dan tombol tambah data.

<img src="images/18-mobile-pasien.png" alt="Daftar pasien — tampilan mobile" width="280">

### 19. Menu petugas — tampilan mobile

Menu navigasi internal yang dapat dibuka dan ditutup pada perangkat ponsel.

<img src="images/19-mobile-menu.png" alt="Menu petugas — tampilan mobile" width="280">

## 10. Pembagian pekerjaan dan kesimpulan

Pada proyek ini, bagian yang saya kerjakan bersama kelompok adalah perancangan UI di Figma dan pengembangan kode. Dokumentasi rancangan antarmuka kelompok mencakup halaman publik, pengelolaan data, formulir, dan tampilan ponsel. Nabil membantu pengembangan serta deployment, sedangkan Benedictus menyusun PRD dan ikut mengembangkan kode. Bantuan AI digunakan untuk penyusunan format dokumentasi.

Dari proyek AmbaCare, kami mempelajari bagaimana sebuah antarmuka web dihubungkan dengan pengelolaan data relasional, validasi aturan bisnis, autentikasi, dan alur transaksi. Rancangan klinik ini tidak hanya membutuhkan formulir CRUD, tetapi juga konsistensi jadwal, kuota, nomor antrean, dan status kunjungan.

Deskripsi implementasi mengikuti bahan tersebut; pengujian source code dan deployment tidak dilakukan ulang dalam penyusunan paket dokumentasi ini.
