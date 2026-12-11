<?php
// Menampilkan pas foto setelah cek hak akses: pemilik atau petugas.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/siswa.php';
require_once __DIR__ . '/includes/upload.php';
$user = require_login();
$s = pendaftar((int)($_GET['id'] ?? 0));
$petugas = in_array($user['role'], HALAMAN['pendaftar'][2], true);
$file = $s && $s['foto'] ? FOTO_DIR . '/' . basename($s['foto']) : '';
if (!$s || $file === '' || !is_file($file) || (!$petugas && (int)$s['user_id'] !== (int)$user['id'])) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . (str_ends_with($file, '.png') ? 'image/png' : 'image/jpeg'));
header('Cache-Control: private, max-age=300');
readfile($file);
