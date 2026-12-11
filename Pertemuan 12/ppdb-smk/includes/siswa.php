<?php
// Data dan aturan biodata calon siswa. Dipakai halaman siswa dan admin.
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
const JENIS_KELAMIN = ['Laki-laki', 'Perempuan'];
const STATUS = ['Menunggu', 'Diterima', 'Ditolak'];

function jurusan_semua(): array
{
    return db()->query('SELECT id, nama FROM jurusan ORDER BY nama')->fetchAll();
}

function nomor_pendaftaran(array $s): string
{
    return 'PPDB-' . str_pad((string)$s['id'], 5, '0', STR_PAD_LEFT);
}

const SQL_PENDAFTAR = 'SELECT c.*, j.nama AS jurusan FROM calon_siswa c LEFT JOIN jurusan j ON j.id = c.jurusan_id';

function biodata_milik(int $userId): ?array
{
    $q = db()->prepare(SQL_PENDAFTAR . ' WHERE c.user_id = ?');
    $q->execute([$userId]);
    return $q->fetch() ?: null;
}

function pendaftar(int $id): ?array
{
    $q = db()->prepare(SQL_PENDAFTAR . ' WHERE c.id = ?');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}

function daftar_pendaftar(string $cari = ''): array
{
    $q = db()->prepare(SQL_PENDAFTAR . ' WHERE c.nama LIKE ? OR c.sekolah_asal LIKE ? ORDER BY c.id');
    $q->execute(['%' . $cari . '%', '%' . $cari . '%']);
    return $q->fetchAll();
}

require_once __DIR__ . '/upload.php';

// Memvalidasi $_POST lalu menyimpan biodata. $lama = baris yang diedit (null jika baru).
// Melempar DomainException berisi pesan untuk pengguna jika ada isian yang tidak valid.
function simpan_biodata(?array $lama, ?int $userId): int
{
    $v = [];
    foreach (['nama' => 64, 'alamat' => 255, 'sekolah_asal' => 64] as $kolom => $max) {
        $teks = trim((string)($_POST[$kolom] ?? ''));
        if ($teks === '' || strlen($teks) > $max) {
            throw new DomainException('Kolom ' . str_replace('_', ' ', $kolom) . ' wajib diisi dan maksimal ' . $max . ' karakter.');
        }
        $v[$kolom] = $teks;
    }
    $v['jenis_kelamin'] = (string)($_POST['jenis_kelamin'] ?? '');
    $v['agama'] = (string)($_POST['agama'] ?? '');
    if (!in_array($v['jenis_kelamin'], JENIS_KELAMIN, true) || !in_array($v['agama'], AGAMA, true)) {
        throw new DomainException('Pilihan jenis kelamin atau agama tidak valid.');
    }
    $v['jurusan_id'] = (int)($_POST['jurusan_id'] ?? 0);
    $j = db()->prepare('SELECT 1 FROM jurusan WHERE id = ?');
    $j->execute([$v['jurusan_id']]);
    if (!$j->fetch()) {
        throw new DomainException('Pilih jurusan yang tersedia.');
    }
    $berkas = $_FILES['foto'] ?? null;
    if ($berkas && $berkas['error'] !== UPLOAD_ERR_NO_FILE) {
        $v['foto'] = simpan_foto($berkas);
    } elseif (empty($lama['foto'])) {
        throw new DomainException('Pas foto wajib diunggah.');
    }

    if ($lama) {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($v)));
        db()->prepare("UPDATE calon_siswa SET $set WHERE id = ?")->execute([...array_values($v), $lama['id']]);
        if (isset($v['foto'])) {
            hapus_foto($lama['foto']); // foto lama diganti
        }
        return (int)$lama['id'];
    }
    $v['user_id'] = $userId;
    db()->prepare('INSERT INTO calon_siswa (' . implode(', ', array_keys($v)) . ') VALUES (' . implode(', ', array_fill(0, count($v), '?')) . ')')
        ->execute(array_values($v));
    return (int)db()->lastInsertId();
}
