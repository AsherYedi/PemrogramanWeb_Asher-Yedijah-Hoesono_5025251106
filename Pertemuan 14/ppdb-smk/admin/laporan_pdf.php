<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/pdf.php';
require_akses('laporan_pdf');
pdf_laporan(daftar_pendaftar(), isset($_GET['download']));
