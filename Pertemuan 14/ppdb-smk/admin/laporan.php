<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/siswa.php';
require_akses('laporan');
$rows = daftar_pendaftar();
$hitung = array_fill_keys(STATUS, 0);
foreach ($rows as $r) {
    $hitung[$r['status']]++;
}
$judul = 'Laporan pendaftar';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <h1>Laporan pendaftar</h1>
    <p class="muted">Jumlah pendaftar: <?= count($rows) ?> (<?= implode(', ', array_map(fn($k, $v) => e($k) . ' ' . $v, array_keys($hitung), $hitung)) ?>)</p>
    <?php if (punya_akses('laporan_pdf')): ?>
        <div class="actions">
            <a class="button" href="<?= e(url('admin/laporan_pdf.php')) ?>" target="_blank">Lihat PDF</a>
            <a class="button secondary" href="<?= e(url('admin/laporan_pdf.php?download=1')) ?>">Unduh PDF</a>
        </div>
    <?php endif; ?>
    <div class="tablewrap">
        <table>
            <thead><tr><th>No.</th><th>Nomor</th><th>Nama</th><th>Sekolah asal</th><th>Jurusan</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td><td><?= e(nomor_pendaftaran($r)) ?></td><td><?= e($r['nama']) ?></td>
                    <td><?= e($r['sekolah_asal']) ?></td><td><?= e($r['jurusan'] ?? '-') ?></td><td><span class="tag"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="6" class="muted">Belum ada pendaftar.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
