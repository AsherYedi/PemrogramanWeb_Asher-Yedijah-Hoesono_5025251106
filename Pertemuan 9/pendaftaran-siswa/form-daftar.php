<?php
require_once __DIR__ . '/config.php';
$lama = $_SESSION['lama'] ?? []; // isian sebelumnya jika proses-pendaftaran.php menolak data
unset($_SESSION['lama']);
kepala('Formulir pendaftaran');
?>
<div class="card narrow">
    <h1>Formulir pendaftaran</h1>
    <p class="muted">Isi data dengan lengkap.</p>
    <form method="post" action="proses-pendaftaran.php">
        <?= csrf_field() ?>
        <?php isian_siswa($lama); ?>
        <button>Simpan</button>
    </form>
</div>
<?php kaki(); ?>
