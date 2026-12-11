<?php
require_once __DIR__ . '/config.php';
$q = db()->prepare('SELECT * FROM calon_siswa WHERE id = ?');
$q->execute([(int)($_GET['id'] ?? 0)]);
$siswa = $q->fetch();
if (!$siswa) {
    flash('Data siswa tidak ditemukan.', 'error');
    pindah('list-siswa.php');
}
$lama = $_SESSION['lama'] ?? $siswa; // isian sebelumnya jika proses-edit.php menolak data
unset($_SESSION['lama']);
kepala('Edit data siswa');
?>
<div class="card narrow">
    <h1>Edit data siswa</h1>
    <form method="post" action="proses-edit.php">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$siswa['id'] ?>">
        <?php isian_siswa($lama); ?>
        <button>Simpan perubahan</button>
        <a class="button secondary" href="list-siswa.php">Batal</a>
    </form>
</div>
<?php kaki(); ?>
