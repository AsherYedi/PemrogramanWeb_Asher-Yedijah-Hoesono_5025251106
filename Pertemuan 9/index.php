<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
date_default_timezone_set('Asia/Jakarta');

$defaults = [
    'nama' => '',
    'id_pelanggan' => '',
    'daya' => '1300',
    'kwh' => '',
    'metode' => 'transfer',
];
$form = $defaults;
$errors = [];
$receipt = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($defaults) as $field) {
        $form[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    $result = validateAndCalculate($form);
    $errors = $result['errors'];
    $receipt = $result['receipt'];
}

$powerOptions = powerOptions();
$paymentOptions = paymentOptions();
$hasSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="VoltPay: contoh aplikasi PHP untuk simulasi perhitungan tagihan listrik dengan validasi form di sisi server.">
    <meta name="theme-color" content="#192b28">
    <title>VoltPay — Simulasi Tagihan Listrik PHP</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="site-shell">
    <header class="topbar">
        <a class="brand" href="index.php" aria-label="VoltPay, kembali ke beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M13 2 5 13h6l-1 9 9-12h-6l1-8Z" fill="currentColor" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
            </span>
            <span>voltpay<span class="brand-dot">.</span></span>
        </a>
        <nav class="top-nav" aria-label="Navigasi utama">
            <a href="#kalkulator">Kalkulator</a>
            <a href="#cara-kerja">Cara kerja</a>
            <a href="README.md" target="_blank" rel="noopener">Dokumentasi <span aria-hidden="true">↗</span></a>
        </nav>
        <span class="header-tag"><span class="pulse"></span> PHP • SERVER SIDE</span>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-content">
                <div class="hero-eyebrow"><span class="eyebrow-line"></span> MINI PROJECT PEMROGRAMAN WEB</div>
                <h1 id="hero-title">Hitung tagihan.<br><em>Tanpa ribet.</em></h1>
                <p>Simulasi pembayaran listrik sederhana untuk mempelajari PHP, pemrosesan form, validasi data, dan perhitungan di sisi server.</p>
                <a class="hero-link" href="#kalkulator">Mulai simulasi <span aria-hidden="true">↗</span></a>
            </div>
            <div class="hero-art" aria-hidden="true">
                <span class="art-ring ring-one"></span><span class="art-ring ring-two"></span>
                <div class="energy-tile"><svg width="112" height="112" viewBox="0 0 24 24" fill="none"><path d="m13.4 2-8 11h6.1L10.6 22l8-11h-6.1L13.4 2Z" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round"/></svg></div>
                <div class="float-label"><span class="float-indicator"></span> ENERGY MADE SIMPLE</div>
                <span class="art-code">&lt;?php echo $total; ?&gt;</span>
            </div>
        </section>

        <section id="kalkulator" class="workspace" aria-labelledby="workspace-title">
            <div class="section-intro">
                <div><span class="section-kicker">01 / SIMULASI</span><h2 id="workspace-title">Kalkulator tagihan listrik</h2><p>Masukkan data pelanggan untuk menghitung estimasi tagihan secara otomatis.</p></div>
                <div class="sample-note">ⓘ &nbsp; Tarif berikut hanya untuk simulasi, bukan tarif resmi PLN.</div>
            </div>

            <div class="workspace-grid">
                <section class="panel form-card" aria-labelledby="form-title">
                    <div class="card-heading"><div class="icon-box"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/></svg></div><div><span class="card-step">LANGKAH 01</span><h3 id="form-title">Data pelanggan</h3></div></div>

                    <?php if ($errors !== []): ?>
                        <div class="alert-error" role="alert"><strong>Periksa kembali inputmu.</strong><span>Ada <?= count($errors) ?> kolom yang perlu diperbaiki sebelum menghitung.</span></div>
                    <?php endif; ?>

                    <form method="post" action="index.php#kalkulator" novalidate>
                        <div class="form-row">
                            <div class="field">
                                <label for="nama">Nama lengkap <span>*</span></label>
                                <input id="nama" type="text" name="nama" placeholder="Contoh: Asher Yedijah Hoesono" maxlength="60" autocomplete="name" value="<?= e($form['nama']) ?>" required aria-invalid="<?= isset($errors['nama']) ? 'true' : 'false' ?>">
                                <?php if (isset($errors['nama'])): ?><small class="field-error"><?= e($errors['nama']) ?></small><?php endif; ?>
                            </div>
                            <div class="field">
                                <label for="id_pelanggan">ID pelanggan <span>*</span></label>
                                <input id="id_pelanggan" type="text" name="id_pelanggan" placeholder="Contoh: PLG-00124" maxlength="20" value="<?= e($form['id_pelanggan']) ?>" required aria-invalid="<?= isset($errors['id_pelanggan']) ? 'true' : 'false' ?>">
                                <?php if (isset($errors['id_pelanggan'])): ?><small class="field-error"><?= e($errors['id_pelanggan']) ?></small><?php endif; ?>
                            </div>
                        </div>
                        <div class="field">
                            <label for="daya">Golongan daya <span>*</span></label>
                            <div class="select-wrap"><select id="daya" name="daya" required aria-invalid="<?= isset($errors['daya']) ? 'true' : 'false' ?>">
                                <?php foreach ($powerOptions as $value => $option): ?>
                                    <option value="<?= e($value) ?>" <?= $form['daya'] === (string) $value ? 'selected' : '' ?>><?= e($option['label']) ?> — <?= e($option['description']) ?> (<?= rupiah($option['rate']) ?>/kWh)</option>
                                <?php endforeach; ?>
                            </select><span class="select-arrow" aria-hidden="true">⌄</span></div>
                            <?php if (isset($errors['daya'])): ?><small class="field-error"><?= e($errors['daya']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="kwh">Pemakaian listrik <span>*</span></label>
                            <div class="input-with-suffix"><input id="kwh" type="number" min="1" max="2000" step="1" inputmode="numeric" name="kwh" placeholder="Contoh: 125" value="<?= e($form['kwh']) ?>" required aria-invalid="<?= isset($errors['kwh']) ? 'true' : 'false' ?>"><span>kWh</span></div>
                            <small class="field-hint">Masukkan jumlah pemakaian pada periode tagihan (1–2.000 kWh).</small>
                            <?php if (isset($errors['kwh'])): ?><small class="field-error"><?= e($errors['kwh']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="metode">Metode pembayaran <span>*</span></label>
                            <div class="select-wrap"><select id="metode" name="metode" required aria-invalid="<?= isset($errors['metode']) ? 'true' : 'false' ?>">
                                <?php foreach ($paymentOptions as $value => $option): ?>
                                    <option value="<?= e($value) ?>" <?= $form['metode'] === $value ? 'selected' : '' ?>><?= e($option['label']) ?> — biaya admin <?= rupiah($option['fee']) ?></option>
                                <?php endforeach; ?>
                            </select><span class="select-arrow" aria-hidden="true">⌄</span></div>
                            <?php if (isset($errors['metode'])): ?><small class="field-error"><?= e($errors['metode']) ?></small><?php endif; ?>
                        </div>
                        <div class="form-actions"><button type="submit" class="submit-button">Hitung tagihan <span aria-hidden="true">↗</span></button><a class="reset-button" href="index.php#kalkulator">Reset</a></div>
                        <p class="form-disclaimer">Data hanya diproses selama request. Tidak ada database atau penyimpanan informasi pelanggan.</p>
                    </form>
                </section>

                <aside class="panel receipt-card" aria-labelledby="receipt-title">
                    <div class="receipt-top"><div class="receipt-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/></svg></div><span class="receipt-kicker">RINGKASAN TAGIHAN</span></div>
                    <h3 id="receipt-title">Rincian pembayaran</h3>
                    <?php if ($receipt !== null): ?>
                        <div class="receipt-status"><span class="status-check">✓</span> Perhitungan berhasil</div>
                        <div class="receipt-total"><span>Total yang harus dibayar</span><strong><?= rupiah($receipt['total']) ?></strong></div>
                        <div class="receipt-dashed"></div>
                        <dl class="receipt-list">
                            <div><dt>Nama pelanggan</dt><dd><?= e($receipt['name']) ?></dd></div>
                            <div><dt>ID pelanggan</dt><dd><?= e($receipt['customer_id']) ?></dd></div>
                            <div><dt>Golongan daya</dt><dd><?= e($receipt['power']) ?></dd></div>
                            <div><dt>Pemakaian</dt><dd><?= e($receipt['kwh']) ?> kWh</dd></div>
                            <div><dt>Tarif per kWh</dt><dd><?= rupiah($receipt['rate']) ?></dd></div>
                            <div><dt>Biaya pemakaian</dt><dd><?= rupiah($receipt['usage_cost']) ?></dd></div>
                            <div><dt>Metode pembayaran</dt><dd><?= e($receipt['payment_method']) ?></dd></div>
                            <div><dt>Biaya admin</dt><dd><?= rupiah($receipt['admin_fee']) ?></dd></div>
                            <div class="receipt-date"><dt>Waktu hitung</dt><dd><?= e($receipt['date']) ?> WIB</dd></div>
                        </dl>
                        <button class="print-button" type="button" onclick="window.print()">Cetak ringkasan <span aria-hidden="true">↗</span></button>
                        <p class="receipt-footnote">Hasil ini adalah simulasi perhitungan, bukan bukti pembayaran resmi.</p>
                    <?php else: ?>
                        <div class="empty-receipt"><span class="empty-symbol" aria-hidden="true">✳</span><h4>Belum ada tagihan</h4><p><?= $hasSubmitted ? 'Perbaiki isian formulir di samping untuk menampilkan perhitungan.' : 'Isi data pelanggan dan tekan tombol “Hitung tagihan” untuk melihat hasilnya di sini.' ?></p></div>
                        <div class="receipt-placeholder"><div class="line long"></div><div class="line medium"></div><div class="line short"></div></div>
                    <?php endif; ?>
                </aside>
            </div>
        </section>

        <section id="cara-kerja" class="explain-section" aria-labelledby="explain-title"><div class="section-intro"><div><span class="section-kicker">02 / ALUR SISTEM</span><h2 id="explain-title">Bagaimana PHP bekerja?</h2><p>Alur singkat dari input pengguna sampai menghasilkan HTML di browser.</p></div></div><div class="steps-grid">
            <article class="step-card"><span class="step-number">01</span><h3>Input form</h3><p>Pengguna mengisi data pelanggan dan mengirimnya menggunakan metode HTTP <code>POST</code>.</p></article>
            <article class="step-card"><span class="step-number">02</span><h3>Proses di server</h3><p>PHP memvalidasi input, memilih tarif berdasarkan daya, lalu menghitung total tagihan.</p></article>
            <article class="step-card"><span class="step-number">03</span><h3>Tampilkan hasil</h3><p>Server menghasilkan HTML yang berisi rincian pembayaran untuk ditampilkan di browser.</p></article>
        </div></section>
    </main>
    <footer class="footer"><div class="footer-brand"><span class="mini-mark">⚡</span> voltpay<span class="brand-dot">.</span></div><span>Mini project Pemrograman Web · PHP Native</span><span>© <?= date('Y') ?> · Untuk pembelajaran</span></footer>
</div>
</body>
</html>
