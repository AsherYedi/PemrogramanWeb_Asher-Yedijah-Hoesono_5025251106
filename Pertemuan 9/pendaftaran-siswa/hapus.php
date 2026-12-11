<?php
require_once __DIR__ . '/config.php';
hanya_post();
db()->prepare('DELETE FROM calon_siswa WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
flash('Data siswa dihapus.');
pindah('list-siswa.php');
