<?php
// Koneksi database (PDO) dan URL dasar aplikasi.
// Nilai bawaan cocok untuk XAMPP. Ubah lewat variabel lingkungan DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD bila perlu.

$root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
$doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', $doc !== '' && str_starts_with($root, $doc) ? rtrim(substr($root, strlen($doc)), '/') : '');

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';port=' . (getenv('DB_PORT') ?: '3306')
             . ';dbname=' . (getenv('DB_NAME') ?: 'ppdb_smk') . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(503);
            exit('Database tidak dapat diakses. Pastikan MySQL berjalan dan periksa config/database.php.');
        }
    }
    return $pdo;
}
