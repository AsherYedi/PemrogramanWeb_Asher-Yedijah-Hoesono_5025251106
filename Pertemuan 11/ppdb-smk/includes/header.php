<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'PPDB') ?> | PPDB SMK Harapan</title>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header>
<nav>
    <strong><a href="<?= e(url('index.php')) ?>">PPDB SMK Harapan</a></strong>
    <a href="<?= e(url('index.php')) ?>">Beranda</a>
    <?php if ($user): ?>
        <?php foreach (HALAMAN as [$path, $label, $roles, $menu]): ?>
            <?php if ($menu && in_array($user['role'], $roles, true)): ?>
                <a href="<?= e(url($path)) ?>"><?= e($label) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <form method="post" action="<?= e(url('auth/logout.php')) ?>"><?= csrf_field() ?><button>Keluar</button></form>
    <?php else: ?>
        <a href="<?= e(url('auth/login.php')) ?>">Masuk</a>
        <a href="<?= e(url('auth/register.php')) ?>">Buat akun</a>
    <?php endif; ?>
</nav>
</header>
<main>
<?php if ($f = flash()): ?>
    <div class="notice <?= $f['type'] === 'error' ? 'error' : '' ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
