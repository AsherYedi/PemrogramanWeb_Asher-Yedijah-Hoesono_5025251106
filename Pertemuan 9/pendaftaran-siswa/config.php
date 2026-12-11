<?php
// Konfigurasi aplikasi: koneksi database (PDO), proteksi CSRF, dan tampilan umum.
// Nilai bawaan cocok untuk XAMPP. Ubah lewat variabel lingkungan DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD bila perlu.
session_start();

const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
const JENIS_KELAMIN = ['Laki-laki', 'Perempuan'];

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';port=' . (getenv('DB_PORT') ?: '3306')
             . ';dbname=' . (getenv('DB_NAME') ?: 'pendaftaran_siswa') . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(503);
            exit('Database tidak dapat diakses. Pastikan MySQL berjalan dan periksa config.php.');
        }
    }
    return $pdo;
}

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// flash('pesan') menyimpan pesan, flash() mengambil dan menghapusnya.
function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

// Dipanggil di awal setiap file proses: hanya menerima POST dengan token yang benar.
function hanya_post(): void
{
    $token = (string)($_SESSION['csrf'] ?? '');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $token === '' || !hash_equals($token, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak valid. Kembali ke halaman sebelumnya lalu coba lagi.');
    }
}

function pindah(string $file): never
{
    header('Location: ' . $file, true, 303);
    exit;
}

// Mengambil dan memeriksa isian formulir. Melempar DomainException jika ada yang tidak valid.
function data_siswa(): array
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
    return $v;
}

function kepala(string $judul): void
{
    $f = flash();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | PPDB SMK Harapan</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<nav>
    <strong><a href="index.php">PPDB SMK Harapan</a></strong>
    <a href="index.php">Beranda</a>
    <a href="form-daftar.php">Daftar</a>
    <a href="list-siswa.php">Data siswa</a>
</nav>
</header>
<main>
<?php if ($f): ?><div class="notice <?= $f['type'] === 'error' ? 'error' : '' ?>"><?= e($f['msg']) ?></div><?php endif; ?>
<?php
}

function kaki(): void
{
    ?>
</main>
<footer>Asher Yedijah Hoesono · 5025251106 · Pemrograman Web (B)</footer>
</body>
</html>
<?php
}

// Isian formulir yang dipakai form-daftar.php dan form-edit.php.
function isian_siswa(array $d = []): void
{
    ?>
<label for="nama">Nama lengkap</label>
<input id="nama" name="nama" maxlength="64" required value="<?= e($d['nama'] ?? '') ?>">

<label for="alamat">Alamat</label>
<textarea id="alamat" name="alamat" maxlength="255" required><?= e($d['alamat'] ?? '') ?></textarea>

<label for="jenis_kelamin">Jenis kelamin</label>
<select id="jenis_kelamin" name="jenis_kelamin" required>
    <?php foreach (JENIS_KELAMIN as $o): ?><option<?= ($d['jenis_kelamin'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
</select>

<label for="agama">Agama</label>
<select id="agama" name="agama" required>
    <?php foreach (AGAMA as $o): ?><option<?= ($d['agama'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
</select>

<label for="sekolah_asal">Sekolah asal</label>
<input id="sekolah_asal" name="sekolah_asal" maxlength="64" required value="<?= e($d['sekolah_asal'] ?? '') ?>">
<?php
}
