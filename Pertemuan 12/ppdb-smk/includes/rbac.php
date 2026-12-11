<?php
// Daftar halaman: [file, label menu, role yang boleh masuk, tampil di menu].
const HALAMAN = [
    'dashboard_siswa' => ['siswa/dashboard.php', 'Dashboard', ['siswa'], true],
    'biodata'         => ['siswa/biodata.php',   'Biodata',   ['siswa'], true],
    'status'          => ['siswa/status.php',    'Status',    ['siswa'], true],
    'dashboard_admin' => ['admin/dashboard.php', 'Dashboard', ['admin'], true],
    'pendaftar'       => ['admin/pendaftar.php', 'Pendaftar', ['admin'], true],
    'pendaftar_form'  => ['admin/pendaftar_form.php', 'Form pendaftar', ['admin'], false],
    'jurusan'         => ['admin/jurusan.php',   'Jurusan',   ['admin'], true],
    'laporan'         => ['admin/laporan.php',   'Laporan',   ['admin'], true],
];

// Aksi di dalam halaman dan role yang boleh melakukannya.
const AKSI = [
    'verifikasi'       => ['admin'],
    'kelola_pendaftar' => ['admin'],
];

const ROLE = ['siswa' => 'Siswa', 'admin' => 'Admin'];

function halaman_awal(string $role): string
{
    return $role === 'siswa' ? 'siswa/dashboard.php' : 'admin/dashboard.php';
}
