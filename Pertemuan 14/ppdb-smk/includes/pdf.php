<?php
// Laporan pendaftar dan bukti pendaftaran dalam bentuk PDF (library FPDF di libs/fpdf).
require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/siswa.php';

function pdf_teks(string $s): string
{
    return iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $s) ?: $s;
}

class PdfPpdb extends FPDF
{
    public string $judul = '';
    public array $kolom = []; // [[label, lebar], ...]; jika diisi, header tabel diulang di tiap halaman

    function Header(): void
    {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 8, 'SMK HARAPAN', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 7, pdf_teks($this->judul), 0, 1, 'C');
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY() + 1, $this->GetPageWidth() - 10, $this->GetY() + 1);
        $this->SetLineWidth(0.2);
        $this->Ln(5);
        if ($this->kolom) {
            $this->kepalaTabel();
        }
    }

    function Footer(): void
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 6, 'Dicetak ' . date('d/m/Y H:i') . '  |  Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'C');
    }

    function kepalaTabel(): void
    {
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(21, 62, 57);
        $this->SetTextColor(255);
        foreach ($this->kolom as [$label, $lebar]) {
            $this->Cell($lebar, 8, $label, 1, 0, 'C', true);
        }
        $this->Ln();
        $this->SetTextColor(0);
    }

    // Memotong teks agar muat di dalam sel.
    function muat(string $s, float $lebar): string
    {
        $s = pdf_teks($s);
        if ($this->GetStringWidth($s) <= $lebar - 2) {
            return $s;
        }
        while ($s !== '' && $this->GetStringWidth($s . '...') > $lebar - 2) {
            $s = substr($s, 0, -1);
        }
        return $s . '...';
    }
}

function pdf_kirim(PdfPpdb $pdf, string $namaFile, bool $unduh): never
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    $pdf->Output($unduh ? 'D' : 'I', $namaFile);
    exit;
}

function pdf_laporan(array $rows, bool $unduh): never
{
    $pdf = new PdfPpdb('L', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(10, 10, 10);
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->judul = 'LAPORAN PENDAFTAR PPDB';
    $pdf->AddPage();
    $pdf->kolom = [['No.', 12], ['Nomor', 28], ['Nama', 62], ['Sekolah asal', 55], ['Jurusan', 72], ['Status', 28]];

    $hitung = array_count_values(array_column($rows, 'status'));
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 6, 'Jumlah pendaftar: ' . count($rows) . '   (Menunggu ' . ($hitung['Menunggu'] ?? 0)
        . ', Diterima ' . ($hitung['Diterima'] ?? 0) . ', Ditolak ' . ($hitung['Ditolak'] ?? 0) . ')', 0, 1);
    $pdf->Ln(2);
    $pdf->kepalaTabel();
    $pdf->SetFont('Arial', '', 9);
    if (!$rows) {
        $pdf->Cell(array_sum(array_column($pdf->kolom, 1)), 8, 'Belum ada pendaftar.', 1, 1, 'C');
    }
    foreach ($rows as $i => $r) {
        $sel = [(string)($i + 1), nomor_pendaftaran($r), $r['nama'], $r['sekolah_asal'], $r['jurusan'] ?? '-', $r['status']];
        foreach ($pdf->kolom as $k => [, $lebar]) {
            $pdf->Cell($lebar, 7, $pdf->muat($sel[$k], $lebar), 1, 0, $k === 0 ? 'C' : 'L');
        }
        $pdf->Ln();
    }
    pdf_kirim($pdf, 'laporan-ppdb.pdf', $unduh);
}

function pdf_bukti(array $s, bool $unduh): never
{
    $pdf = new PdfPpdb('P', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(20, 10, 20);
    $pdf->judul = 'BUKTI PENDAFTARAN PESERTA DIDIK BARU';
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, 'Nomor pendaftaran: ' . nomor_pendaftaran($s), 0, 1);
    $pdf->Ln(2);

    $atas = $pdf->GetY();
    $file = $s['foto'] ? FOTO_DIR . '/' . basename($s['foto']) : '';
    $pdf->Rect(150, $atas, 30, 40);
    if ($file !== '' && is_file($file)) {
        $pdf->Image($file, 150, $atas, 30, 40, str_ends_with($file, '.png') ? 'PNG' : 'JPG');
    } else {
        $pdf->SetXY(150, $atas + 17);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(30, 6, 'Foto belum ada', 0, 0, 'C');
    }

    $pdf->SetXY(20, $atas);
    $baris = ['Nama' => $s['nama'], 'Alamat' => $s['alamat'], 'Jenis kelamin' => $s['jenis_kelamin'], 'Agama' => $s['agama'],
              'Sekolah asal' => $s['sekolah_asal'], 'Jurusan' => $s['jurusan'] ?? '-', 'Status' => $s['status']];
    foreach ($baris as $label => $nilai) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(35, 8, $label, 0, 0);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(3, 8, ':', 0, 0);
        $pdf->Cell(85, 8, $pdf->muat((string)$nilai, 85), 0, 1);
    }
    $pdf->SetY(max($pdf->GetY(), $atas + 44) + 6);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->MultiCell(0, 5, pdf_teks('Dokumen ini adalah bukti pengisian formulir pendaftaran, bukan surat penerimaan. Status akhir mengikuti hasil verifikasi panitia.'));
    pdf_kirim($pdf, 'bukti-ppdb-' . $s['id'] . '.pdf', $unduh);
}
