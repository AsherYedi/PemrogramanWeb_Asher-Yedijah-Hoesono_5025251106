<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
require_akses('pendaftar');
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
    <div class="tablewrap">
        <table>
            <thead><tr><th>No.</th><th>Nomor</th><th>Nama</th><th>Alamat</th><th>Jenis kelamin</th><th>Agama</th><th>Sekolah asal</th><th>Jurusan</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td><td><?= e(nomor_pendaftaran($r)) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['alamat']) ?></td>
                    <td><?= e($r['jenis_kelamin']) ?></td><td><?= e($r['agama']) ?></td><td><?= e($r['sekolah_asal']) ?></td>
                    <td><?= e($r['jurusan'] ?? '-') ?></td><td><span class="tag"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="9" class="muted">Belum ada pendaftar.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
