-- Buat database kosong (misalnya ppdb_smk), pilih database itu, lalu import file ini.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(64) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('siswa','admin','pegawai','pengurus') NOT NULL DEFAULT 'siswa',
    active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS calon_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL UNIQUE,
    nama VARCHAR(64) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(16) NOT NULL,
    agama VARCHAR(16) NOT NULL,
    sekolah_asal VARCHAR(64) NOT NULL,
    jurusan_id INT NULL,
    foto VARCHAR(64) NULL,
    status ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
    CONSTRAINT fk_calon_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_calon_jurusan FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO jurusan (nama) VALUES ('Rekayasa Perangkat Lunak'), ('Teknik Komputer dan Jaringan'), ('Desain Komunikasi Visual');

-- Akun admin untuk latihan lokal: admin@local.test / AdminLatihan123!  (ganti jika dipakai di luar latihan)
INSERT IGNORE INTO users (nama, email, password, role) VALUES ('Admin PPDB', 'admin@local.test', '$2y$12$KWqPLGVCrMhnOfL/QaHAoOEayQOadqsecOP3uubrHj0VNk6KdIbAe', 'admin');
