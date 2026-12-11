<?php
require_once __DIR__ . '/../includes/auth.php';
$admin = require_akses('users');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $role = (string)($_POST['role'] ?? '');
    $aktif = (string)($_POST['active'] ?? '');
    $q = db()->prepare('SELECT id FROM users WHERE id = ?');
    $q->execute([$id]);
    $punya = db()->prepare('SELECT 1 FROM calon_siswa WHERE user_id = ?');
    $punya->execute([$id]);
    if (!$q->fetch() || $id === (int)$admin['id'] || !isset(ROLE[$role]) || !in_array($aktif, ['0', '1'], true)) {
        flash('Perubahan pengguna tidak valid.', 'error');
    } elseif ($role !== 'siswa' && $punya->fetch()) {
        flash('Akun yang sudah mendaftar tidak dapat dijadikan petugas.', 'error');
    } else {
        db()->prepare('UPDATE users SET role = ?, active = ? WHERE id = ?')->execute([$role, (int)$aktif, $id]);
        flash('Hak akses disimpan.');
    }
    redirect('admin/users.php');
}

$users = db()->query('SELECT id, nama, email, role, active FROM users ORDER BY id')->fetchAll();
$judul = 'Manajemen pengguna';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1>Manajemen pengguna</h1>
    <p class="muted">Admin dapat mengatur role dan status akun pengguna lain.</p>
    <div class="tablewrap">
        <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Pengaturan</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['nama']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <?php if ((int)$u['id'] === (int)$admin['id']): ?>
                            Admin (akun ini)
                        <?php else: ?>
                            <form method="post">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                <label for="role<?= (int)$u['id'] ?>">Role</label>
                                <select id="role<?= (int)$u['id'] ?>" name="role">
                                    <?php foreach (ROLE as $kode => $label): ?><option value="<?= e($kode) ?>"<?= $u['role'] === $kode ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                                </select>
                                <label for="active<?= (int)$u['id'] ?>">Status akun</label>
                                <select id="active<?= (int)$u['id'] ?>" name="active">
                                    <option value="1"<?= $u['active'] ? ' selected' : '' ?>>Aktif</option>
                                    <option value="0"<?= $u['active'] ? '' : ' selected' ?>>Nonaktif</option>
                                </select>
                                <button class="small">Simpan</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
