<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
require_once __DIR__ . '/../includes/upload.php';
require_akses('pendaftar');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'verifikasi') {
        $status = (string)($_POST['status'] ?? '');
        if (!boleh('verifikasi')) {
            tolak();
        }
        if (!in_array($status, STATUS, true) || !pendaftar($id)) {
            flash('Status atau data tidak valid.', 'error');
        } else {
            db()->prepare('UPDATE calon_siswa SET status = ? WHERE id = ?')->execute([$status, $id]);
            flash('Status diperbarui.');
        }
    } elseif ($aksi === 'hapus') {
        if (!boleh('kelola_pendaftar')) {
            tolak();
        }
        if ($lama = pendaftar($id)) {
            hapus_foto($lama['foto']);
        }
        db()->prepare('DELETE FROM calon_siswa WHERE id = ?')->execute([$id]);
        flash('Data dihapus.');
    }
    redirect('admin/pendaftar.php');
}

$cari = trim((string)($_GET['q'] ?? ''));
$rows = daftar_pendaftar($cari);
$judul = 'Data pendaftar';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1>Data pendaftar</h1>
    <p class="muted">Jumlah: <?= count($rows) ?></p>
    <form method="get">
        <label for="q">Cari nama atau sekolah</label>
        <div class="actions"><input style="max-width:360px" id="q" name="q" value="<?= e($cari) ?>" placeholder="Cari..."><button>Cari</button></div>
    </form>
    <?php if (boleh('kelola_pendaftar')): ?>
        <a class="button" href="<?= e(url('admin/pendaftar_form.php')) ?>">Tambah siswa</a>
    <?php endif; ?>
    <div class="tablewrap">
        <table>
            <thead><tr><th>No.</th><th>Foto</th><th>Nomor</th><th>Nama</th><th>Alamat</th><th>Jenis kelamin</th><th>Agama</th><th>Sekolah asal</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?php if ($r['foto']): ?><img class="foto" alt="Pas foto" src="<?= e(url('lihat-foto.php?id=' . $r['id'])) ?>"><?php else: ?>-<?php endif; ?></td>
                    <td><?= e(nomor_pendaftaran($r)) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['alamat']) ?></td>
                    <td><?= e($r['jenis_kelamin']) ?></td><td><?= e($r['agama']) ?></td><td><?= e($r['sekolah_asal']) ?></td>
                    <td><?= e($r['jurusan'] ?? '-') ?></td><td><span class="tag"><?= e($r['status']) ?></span></td>
                    <td>
                        <div class="actions">
                            <?php if (boleh('kelola_pendaftar')): ?>
                                <a class="button secondary small" href="<?= e(url('admin/pendaftar_form.php?id=' . $r['id'])) ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Hapus data pendaftar ini?')">
                                    <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <button class="danger small">Hapus</button>
                                </form>
                            <?php endif; ?>
                            <?php if (boleh('verifikasi')): ?>
                                <form method="post">
                                    <?= csrf_field() ?><input type="hidden" name="aksi" value="verifikasi"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <label for="status<?= (int)$r['id'] ?>">Verifikasi</label>
                                    <select id="status<?= (int)$r['id'] ?>" name="status">
                                        <?php foreach (STATUS as $st): ?><option<?= $r['status'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?>
                                    </select>
                                    <button class="small">Ubah</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="11" class="muted">Belum ada pendaftar.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
