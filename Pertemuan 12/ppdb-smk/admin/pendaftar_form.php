<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
require_akses('pendaftar_form');
$id = (int)($_GET['id'] ?? 0);
$row = $id ? pendaftar($id) : null;
if ($id && !$row) {
    flash('Data pendaftar tidak ditemukan.', 'error');
    redirect('admin/pendaftar.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        simpan_biodata($row, null);
        flash('Data pendaftar disimpan.');
        redirect('admin/pendaftar.php');
    } catch (DomainException $ex) {
        $error = $ex->getMessage();
    }
}
$data = $error ? array_merge($row ?? [], $_POST) : ($row ?? []);
$jurusan = jurusan_semua();
$judul = $row ? 'Edit pendaftar' : 'Tambah pendaftar';
include __DIR__ . '/../includes/header.php';
?>
<div class="card narrow">
    <h1><?= e($judul) ?></h1>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php include __DIR__ . '/../includes/form_biodata.php'; ?>
        <button>Simpan</button>
        <a class="button secondary" href="<?= e(url('admin/pendaftar.php')) ?>">Batal</a>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
