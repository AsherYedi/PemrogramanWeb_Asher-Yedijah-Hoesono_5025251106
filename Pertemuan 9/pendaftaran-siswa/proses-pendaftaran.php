<?php
require_once __DIR__ . '/config.php';
hanya_post();
try {
    $v = data_siswa();
} catch (DomainException $ex) {
    $_SESSION['lama'] = $_POST;
    flash($ex->getMessage(), 'error');
    pindah('form-daftar.php');
}
db()->prepare('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)')
    ->execute([$v['nama'], $v['alamat'], $v['jenis_kelamin'], $v['agama'], $v['sekolah_asal']]);
flash('Pendaftaran berhasil disimpan.');
pindah('list-siswa.php');
