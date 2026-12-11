<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf.php';
$user = require_akses('bukti_pdf');
$s = biodata_milik((int)$user['id']); // hanya data milik akun yang login
if (!$s) {
    flash('Belum ada pendaftaran.', 'error');
    redirect('siswa/status.php');
}
pdf_bukti($s, isset($_GET['download']));
