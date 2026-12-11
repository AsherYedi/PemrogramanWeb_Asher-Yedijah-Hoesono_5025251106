<?php
require_once __DIR__ . '/includes/auth.php';
if ($user = current_user()) {
    redirect(halaman_awal($user['role']));
}
$judul = 'Pendaftaran siswa baru';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="eyebrow">Penerimaan peserta didik baru</div>
    <h1>Selamat datang di SMK Harapan</h1>
    <p>Daftarkan diri untuk melanjutkan pendidikan ke sekolah menengah kejuruan. Isi biodata dan pantau status pendaftaran melalui website ini.</p>
    <a class="button" href="<?= e(url('auth/register.php')) ?>">Buat akun pendaftar</a>
    <a class="button secondary" href="<?= e(url('auth/login.php')) ?>">Masuk</a>
</section>
<div class="grid">
    <div class="card"><h3>1. Buat akun</h3><p class="muted">Gunakan email dan password untuk mengakses portal.</p></div>
    <div class="card"><h3>2. Lengkapi biodata</h3><p class="muted">Masukkan identitas, sekolah asal, dan pilihan jurusan.</p></div>
    <div class="card"><h3>3. Cek status</h3><p class="muted">Pantau hasil verifikasi pada halaman status.</p></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
