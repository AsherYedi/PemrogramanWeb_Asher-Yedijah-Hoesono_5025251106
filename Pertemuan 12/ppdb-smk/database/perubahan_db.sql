-- Untuk database dari Pertemuan 11: tambahkan kolom nama file pas foto.
ALTER TABLE calon_siswa ADD COLUMN foto VARCHAR(64) NULL AFTER jurusan_id;
