<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
$user = require_akses('biodata');
$row = biodata_milik((int)$user['id']);
if ($row && $row['status'] !== 'Menunggu') {
    flash('Biodata sudah diverifikasi dan tidak dapat diubah.', 'error');
    redirect('siswa/status.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        simpan_biodata($row, (int)$user['id']);
        flash('Biodata disimpan.');
        redirect('siswa/status.php');
    } catch (DomainException $ex) {
        $error = $ex->getMessage();
    }
}
$data = $error ? array_merge($row ?? [], $_POST) : ($row ?? []);
$jurusan = jurusan_semua();
$judul = 'Formulir pendaftaran';
include __DIR__ . '/../includes/header.php';
?>
<div class="card narrow">
    <h1><?= $row ? 'Edit biodata' : 'Formulir pendaftaran' ?></h1>
    <p class="muted">Isi data dengan lengkap.</p>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php include __DIR__ . '/../includes/form_biodata.php'; ?>
        <button>Simpan biodata</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
