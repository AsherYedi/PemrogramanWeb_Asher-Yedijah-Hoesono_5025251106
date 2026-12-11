<?php
require_once __DIR__ . '/config.php';
hanya_post();
$id = (int)($_POST['id'] ?? 0);
try {
    $v = data_siswa();
} catch (DomainException $ex) {
    $_SESSION['lama'] = $_POST;
    flash($ex->getMessage(), 'error');
    pindah('form-edit.php?id=' . $id);
}
db()->prepare('UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ? WHERE id = ?')
    ->execute([$v['nama'], $v['alamat'], $v['jenis_kelamin'], $v['agama'], $v['sekolah_asal'], $id]);
flash('Data siswa diperbarui.');
pindah('list-siswa.php');
