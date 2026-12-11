<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
require_akses('jurusan');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $nama = trim((string)($_POST['nama'] ?? ''));
        $ada = db()->prepare('SELECT 1 FROM jurusan WHERE nama = ?');
        $ada->execute([$nama]);
        if ($nama === '' || strlen($nama) > 100 || $ada->fetch()) {
            flash('Nama jurusan kosong, terlalu panjang, atau sudah ada.', 'error');
        } else {
            db()->prepare('INSERT INTO jurusan (nama) VALUES (?)')->execute([$nama]);
            flash('Jurusan ditambahkan.');
        }
    } elseif ($aksi === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $dipakai = db()->prepare('SELECT 1 FROM calon_siswa WHERE jurusan_id = ?');
        $dipakai->execute([$id]);
        if ($dipakai->fetch()) {
            flash('Jurusan masih digunakan pendaftar.', 'error');
        } else {
            db()->prepare('DELETE FROM jurusan WHERE id = ?')->execute([$id]);
            flash('Jurusan dihapus.');
        }
    }
    redirect('admin/jurusan.php');
}
$judul = 'Jurusan';
include __DIR__ . '/../includes/header.php';
?>
<div class="grid">
    <div class="card">
        <h2>Tambah jurusan</h2>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
            <label for="nama">Nama jurusan</label>
            <input id="nama" name="nama" maxlength="100" required>
            <button>Tambah</button>
        </form>
    </div>
    <div class="card">
        <h2>Daftar jurusan</h2>
        <table>
            <thead><tr><th>Nama</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach (jurusan_semua() as $j): ?>
                <tr>
                    <td><?= e($j['nama']) ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Hapus jurusan ini?')">
                            <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
                            <button class="danger small">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
