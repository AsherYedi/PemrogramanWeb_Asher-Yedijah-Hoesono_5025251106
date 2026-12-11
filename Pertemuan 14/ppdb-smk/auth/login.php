<?php
require_once __DIR__ . '/../includes/auth.php';
if ($u = current_user()) {
    redirect(halaman_awal($u['role']));
}
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $q = db()->prepare('SELECT id, password, role, active FROM users WHERE email = ?');
    $q->execute([$email]);
    $row = $q->fetch();
    if (!$row || !$row['active'] || !password_verify((string)($_POST['password'] ?? ''), $row['password'])) {
        $error = 'Email atau password tidak sesuai.';
    } else {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$row['id'];
        redirect(halaman_awal($row['role']));
    }
}
$judul = 'Masuk';
include __DIR__ . '/../includes/header.php';
?>
<div class="card narrow">
    <h1>Masuk ke portal</h1>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= e($email) ?>">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <button>Masuk</button>
    </form>
    <p>Belum punya akun? <a href="<?= e(url('auth/register.php')) ?>">Daftar</a></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
