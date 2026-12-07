<?php
// FPDF dipakai setelah composer install. Renderer dasar tersedia untuk latihan offline.
function pdfText(string $s): string { return iconv('UTF-8','Windows-1252//TRANSLIT//IGNORE',$s) ?: $s; }
function pdfOutput(string $title,array $lines,string $filename,bool $download): void {
    $autoload=dirname(__DIR__).'/vendor/autoload.php';
    if(is_file($autoload)) require_once $autoload;
    if(class_exists('FPDF')) {
        $pdf=new FPDF('P','mm','A4'); $pdf->SetAutoPageBreak(true,15); $pdf->AddPage();
        $pdf->SetFont('Arial','B',16); $pdf->Cell(0,10,'SMK HARAPAN',0,1,'C'); $pdf->SetFont('Arial','B',12); $pdf->Cell(0,8,pdfText($title),0,1,'C'); $pdf->Ln(5); $pdf->SetFont('Arial','',10);
        foreach($lines as $line) $pdf->MultiCell(0,6,pdfText($line));
        $pdf->Ln(4); $pdf->Cell(0,6,'Tanggal cetak: '.date('d/m/Y'),0,1); $pdf->Output($download?'D':'I',$filename); return;
    }
    // PDF 1.4 sederhana (font Helvetica bawaan); tidak memerlukan ekstensi tambahan.
    $flat=[]; foreach($lines as $line) foreach(explode("\n",wordwrap(pdfText($line),86,"\n",true)) as $part) $flat[]=$part;
    $pages=array_chunk($flat ?: ['Belum ada data.'],44); $objs=[1=>'<< /Type /Catalog /Pages 2 0 R >>',3=>'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>']; $kids=[];
    $esc=fn($s)=>str_replace(['\\','(',')',"\r","\n"],['\\\\','\\(','\\)','',' '],$s);
    foreach($pages as $i=>$page) { $pid=4+2*$i; $sid=$pid+1; $kids[]="$pid 0 R"; $stream="BT /F1 17 Tf 48 790 Td (SMK HARAPAN) Tj /F1 13 Tf 0 -24 Td (".$esc(pdfText($title)).") Tj /F1 10 Tf 0 -28 Td "; foreach($page as $line) $stream.='('.$esc($line).") Tj 0 -15 Td\n"; $stream.="ET BT /F1 9 Tf 48 38 Td (".$esc('Tanggal cetak: '.date('d/m/Y').' | Halaman '.($i+1)).") Tj ET"; $objs[$pid]="<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents $sid 0 R >>"; $objs[$sid]='<< /Length '.strlen($stream).">>\nstream\n".$stream."\nendstream"; }
    $objs[2]='<< /Type /Pages /Count '.count($kids).' /Kids ['.implode(' ',$kids).'] >>'; ksort($objs); $raw="%PDF-1.4\n%\xe2\xe3\xcf\xd3\n"; $offsets=[0]; foreach($objs as $i=>$obj) { $offsets[$i]=strlen($raw); $raw.="$i 0 obj\n$obj\nendobj\n"; } $xref=strlen($raw); $raw.="xref\n0 ".count($offsets)."\n0000000000 65535 f \n"; for($i=1;$i<count($offsets);$i++) $raw.=sprintf("%010d 00000 n \n",$offsets[$i]); $raw.="trailer\n<< /Size ".count($offsets)." /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    header('Content-Type: application/pdf'); header('Content-Disposition: '.($download?'attachment':'inline').'; filename="'.$filename.'"'); echo $raw;
}
function renderReport(array $rows,array $majors,bool $download): void { $map=array_column($majors,'nama','id'); $lines=['Jumlah pendaftar: '.count($rows),'']; foreach($rows as $i=>$r) { $lines[]=($i+1).'. '.$r['nama'].' | '.$r['sekolah_asal']; $lines[]='    Jurusan: '.($map[$r['jurusan_id']]??'-').' | Status: '.$r['status']; } pdfOutput('Laporan Pendaftar PPDB',$lines,'laporan-ppdb.pdf',$download); }
function renderReceipt(array $r,array $majors,bool $download): void { $map=array_column($majors,'nama','id'); $lines=['Nomor: PPDB-'.str_pad((string)$r['id'],5,'0',STR_PAD_LEFT),'Nama: '.$r['nama'],'Alamat: '.$r['alamat'],'Jenis kelamin: '.$r['jenis_kelamin'],'Agama: '.$r['agama'],'Sekolah asal: '.$r['sekolah_asal'],'Jurusan: '.($map[$r['jurusan_id']]??'-'),'Status: '.$r['status'],'','Simpan dokumen ini sebagai bukti pengisian formulir.']; pdfOutput('Bukti Pendaftaran PPDB',$lines,'bukti-ppdb-'.$r['id'].'.pdf',$download); }
