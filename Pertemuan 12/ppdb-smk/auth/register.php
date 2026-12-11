<?php
require_once __DIR__ . '/../includes/auth.php';
if (current_user()) {
    redirect('index.php');
}
$error = '';
$nama = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim((string)($_POST['nama'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');
    if ($nama === '' || strlen($nama) > 64 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 191 || strlen($pass) < 8 || strlen($pass) > 72) {
        $error = 'Isi nama, email yang valid, dan password 8–72 karakter.';
    } else {
        $q = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $q->execute([$email]);
        if ($q->fetch()) {
            $error = 'Email sudah digunakan.';
        } else {
            db()->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)')
                ->execute([$nama, $email, password_hash($pass, PASSWORD_DEFAULT), 'siswa']);
            flash('Akun dibuat. Silakan masuk.');
            redirect('auth/login.php');
        }
    }
}
$judul = 'Buat akun';
include __DIR__ . '/../includes/header.php';
?>
<div class="card narrow">
    <h1>Buat akun siswa</h1>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" maxlength="64" required value="<?= e($nama) ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="191" required value="<?= e($email) ?>">
        <label for="password">Password (minimal 8 karakter)</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="72" required>
        <button>Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="<?= e(url('auth/login.php')) ?>">Masuk</a></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
