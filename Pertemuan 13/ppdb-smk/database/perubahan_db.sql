-- Untuk database dari Pertemuan 12: tambahkan role pegawai dan pengurus.
ALTER TABLE users MODIFY role ENUM('siswa','admin','pegawai','pengurus') NOT NULL DEFAULT 'siswa';
