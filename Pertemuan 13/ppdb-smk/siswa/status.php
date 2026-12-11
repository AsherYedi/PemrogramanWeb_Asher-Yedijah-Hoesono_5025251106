<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
$user = require_akses('status');
$s = biodata_milik((int)$user['id']);
$judul = 'Status pendaftaran';
include __DIR__ . '/../includes/header.php';
?>
<div class="card narrow">
    <h1>Status pendaftaran</h1>
    <?php if (!$s): ?>
        <p>Belum ada pendaftaran.</p>
        <a class="button" href="<?= e(url('siswa/biodata.php')) ?>">Isi biodata</a>
    <?php else: ?>
        <p>Nomor pendaftaran: <strong><?= e(nomor_pendaftaran($s)) ?></strong></p>
        <p>Nama: <?= e($s['nama']) ?></p>
        <p>Jurusan: <?= e($s['jurusan'] ?? '-') ?></p>
        <p>Status: <span class="tag"><?= e($s['status']) ?></span></p>
        <?php if ($s['foto']): ?>
            <img class="foto" src="<?= e(url('lihat-foto.php?id=' . $s['id'])) ?>" alt="Pas foto">
        <?php endif; ?>
        <?php if ($s['status'] === 'Menunggu'): ?>
            <p><a class="button" href="<?= e(url('siswa/biodata.php')) ?>">Edit biodata</a></p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
