<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
$user = require_akses('dashboard_siswa');
$s = biodata_milik((int)$user['id']);
$judul = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="hero">
    <div class="eyebrow">Dashboard siswa</div>
    <h1>Halo, <?= e($user['nama']) ?></h1>
    <p>Kelola pendaftaran melalui menu yang tersedia.</p>
</div>
<div class="grid">
    <div class="card">
        <h3>Biodata &amp; pendaftaran</h3>
        <p><?= $s ? 'Biodata sudah disimpan.' : 'Lengkapi biodata terlebih dahulu.' ?></p>
        <?php if (!$s || $s['status'] === 'Menunggu'): ?>
            <a class="button" href="<?= e(url('siswa/biodata.php')) ?>">Buka formulir</a>
        <?php endif; ?>
    </div>
    <div class="card">
        <h3>Status pendaftaran</h3>
        <p><?= e($s['status'] ?? 'Belum mendaftar') ?></p>
        <a class="button" href="<?= e(url('siswa/status.php')) ?>">Lihat status</a>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
