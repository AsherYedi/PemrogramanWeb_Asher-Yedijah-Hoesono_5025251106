<?php
require_once __DIR__ . '/config.php';
$cari = trim((string)($_GET['q'] ?? ''));
$q = db()->prepare('SELECT * FROM calon_siswa WHERE nama LIKE ? OR sekolah_asal LIKE ? ORDER BY id');
$q->execute(['%' . $cari . '%', '%' . $cari . '%']);
$rows = $q->fetchAll();
kepala('Data pendaftar');
?>
<div class="card">
    <h1>Data pendaftar</h1>
    <p class="muted">Jumlah: <?= count($rows) ?></p>
    <form method="get">
        <label for="q">Cari nama atau sekolah</label>
        <div class="actions"><input style="max-width:360px" id="q" name="q" value="<?= e($cari) ?>" placeholder="Cari..."><button>Cari</button></div>
    </form>
    <a class="button" href="form-daftar.php">Tambah siswa</a>
    <div class="tablewrap">
        <table>
            <thead><tr><th>No.</th><th>Nama</th><th>Alamat</th><th>Jenis kelamin</th><th>Agama</th><th>Sekolah asal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['alamat']) ?></td>
                    <td><?= e($r['jenis_kelamin']) ?></td><td><?= e($r['agama']) ?></td><td><?= e($r['sekolah_asal']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="button secondary small" href="form-edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
                            <form method="post" action="hapus.php" onsubmit="return confirm('Hapus data siswa ini?')">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button class="danger small">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7" class="muted">Belum ada pendaftar.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php kaki(); ?>
