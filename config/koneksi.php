<?php
$config = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'database' => getenv('DB_NAME') ?: 'gamestore_db',
];

if (file_exists(__DIR__ . '/koneksi.local.php')) {
    $config = array_merge($config, require __DIR__ . '/koneksi.local.php');
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($config['host'], $config['user'], $config['password'], $config['database']);

if (!$conn) {
    error_log('GameStore: koneksi database gagal - ' . mysqli_connect_error());
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL menyala dan database sudah diimpor (lihat README).');
}

mysqli_set_charset($conn, 'utf8mb4');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
