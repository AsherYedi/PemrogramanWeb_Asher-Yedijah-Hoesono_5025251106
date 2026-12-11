<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
$user = require_akses('dashboard_admin');
$hitung = ['Semua' => 0] + array_fill_keys(STATUS, 0);
foreach (daftar_pendaftar() as $s) {
    $hitung['Semua']++;
    $hitung[$s['status']]++;
}
$judul = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="hero">
    <div class="eyebrow">Dashboard <?= e(ROLE[$user['role']]) ?></div>
    <h1>Halo, <?= e($user['nama']) ?></h1>
    <p>Pantau jumlah pendaftar dan kelola data melalui menu di atas.</p>
</div>
<div class="grid">
    <?php foreach ($hitung as $label => $jumlah): ?>
        <div class="card"><span class="muted"><?= e($label) ?></span><div class="stat"><?= $jumlah ?></div></div>
    <?php endforeach; ?>
</div>
<a class="button" href="<?= e(url('admin/pendaftar.php')) ?>">Lihat pendaftar</a>
<?php include __DIR__ . '/../includes/footer.php'; ?>
