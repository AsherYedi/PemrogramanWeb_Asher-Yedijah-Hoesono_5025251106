<?php
// Session, fungsi pembantu, dan pengecekan hak akses.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/rbac.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
header('X-Content-Type-Options: nosniff');

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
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

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $token = (string)($_SESSION['csrf'] ?? '');
    if ($token === '' || !hash_equals($token, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Form kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['uid'])) {
            $q = db()->prepare('SELECT id, nama, email, role FROM users WHERE id = ? AND active = 1');
            $q->execute([$_SESSION['uid']]);
            $user = $q->fetch() ?: null;
        }
    }
    return $user;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        flash('Silakan masuk terlebih dahulu.', 'error');
        redirect('auth/login.php');
    }
    return $u;
}

function tolak(): never
{
    http_response_code(403);
    $judul = 'Akses ditolak';
    include __DIR__ . '/header.php';
    echo '<div class="card narrow"><h2>Akses ditolak</h2><p>Anda tidak memiliki hak akses untuk halaman ini.</p></div>';
    include __DIR__ . '/footer.php';
    exit;
}

function punya_akses(string $kunci): bool
{
    $u = current_user();
    return $u !== null && in_array($u['role'], HALAMAN[$kunci][2], true);
}

// Halaman hanya boleh dibuka role yang terdaftar di HALAMAN.
function require_akses(string $kunci): array
{
    $u = require_login();
    if (!punya_akses($kunci)) {
        tolak();
    }
    return $u;
}

// Cek hak akses untuk satu aksi (tombol atau permintaan POST) sesuai AKSI.
function boleh(string $aksi): bool
{
    $u = current_user();
    return $u !== null && in_array($u['role'], AKSI[$aksi] ?? [], true);
}
