<?php
require_once __DIR__ . '/config.php';
$jumlah = (int)db()->query('SELECT COUNT(*) FROM calon_siswa')->fetchColumn();
kepala('Pendaftaran siswa baru');
?>
<section class="hero">
    <div class="eyebrow">Penerimaan peserta didik baru</div>
    <h1>Selamat datang di SMK Harapan</h1>
    <p>Daftarkan diri untuk melanjutkan pendidikan ke sekolah menengah kejuruan. Isi formulir lalu lihat datanya pada daftar siswa.</p>
    <a class="button" href="form-daftar.php">Daftar siswa</a>
    <a class="button secondary" href="list-siswa.php">Lihat pendaftar</a>
</section>
<div class="card">
    <span class="muted">Jumlah siswa terdaftar</span>
    <div class="stat"><?= $jumlah ?></div>
    <p class="muted">Demo CRUD terbuka tanpa login; gunakan data fiktif saja.</p>
</div>
<?php kaki(); ?>
