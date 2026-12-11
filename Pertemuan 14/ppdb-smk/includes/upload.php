<?php
// Upload pas foto 3 × 4: validasi, penyimpanan di uploads/foto, dan penghapusan.
const FOTO_DIR = __DIR__ . '/../uploads/foto';
const FOTO_MAKS = 1048576; // 1 MB

// Mengembalikan nama file yang disimpan. Melempar DomainException jika file tidak layak.
function simpan_foto(array $f): string
{
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > FOTO_MAKS || !is_uploaded_file($f['tmp_name'])) {
        throw new DomainException('Upload gagal atau ukuran melebihi 1 MB.');
    }
    $info = @getimagesize($f['tmp_name']); // memeriksa isi file, bukan hanya ekstensi
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$info['mime'] ?? ''] ?? null;
    if (!$info || !$ext || $info[0] > 6000 || $info[1] > 6000) {
        throw new DomainException('Gunakan gambar JPEG atau PNG yang valid.');
    }
    if (!is_dir(FOTO_DIR)) {
        mkdir(FOTO_DIR, 0755, true);
    }
    $nama = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], FOTO_DIR . '/' . $nama)) {
        throw new DomainException('Foto tidak dapat disimpan.');
    }
    return $nama;
}

function hapus_foto(?string $nama): void
{
    if ($nama && preg_match('/^[a-f0-9]{32}\.(jpg|png)$/', $nama)) {
        @unlink(FOTO_DIR . '/' . $nama);
    }
}
