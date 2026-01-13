<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
ob_start();
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

if (!sudah_login()) {
    redirect('login.php');
}

define('APP', true);

$halaman_tersedia = [
    'dashboard' => 'Dashboard',
    'berita_list' => 'Daftar Berita',
    'berita_add' => 'Tambah Berita',
    'berita_edit' => 'Edit Berita',
    'berita_detail' => 'Detail Berita',
    'kategori_list' => 'Kategori',
];

$page = $_GET['page'] ?? 'dashboard';
if (!isset($halaman_tersedia[$page])) {
    $page = 'dashboard';
}

$judul_halaman = $halaman_tersedia[$page];
$flash = ambil_flash();

require 'includes/header.php';

try {
    require 'view/' . $page . '.php';
} catch (mysqli_sql_exception $ex) {
    error_log('GameStore: ' . $ex->getMessage());
    echo '<div class="alert alert-error">Terjadi kesalahan pada database. Pastikan database sudah diimpor (lihat README).</div>';
}

require 'includes/footer.php';

ob_end_flush();
