<?php
require_once '_boot.php';
wajib_login();
wajib_post('../index.php?page=kategori_list');

$id = (int) ($_POST['id'] ?? 0);
$nama = trim($_POST['nama_kategori'] ?? '');

if (mb_strlen($nama) < 2 || mb_strlen($nama) > 50) {
    flash('error', 'Nama kategori harus 2 sampai 50 karakter.');
    redirect('../index.php?page=kategori_list');
}

try {
    query_jalankan($conn, 'UPDATE kategori SET nama_kategori = ? WHERE id = ?', 'si', [$nama, $id]);
    flash('sukses', 'Kategori diperbarui menjadi "' . $nama . '".');
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() == 1062) {
        flash('error', 'Kategori "' . $nama . '" sudah ada.');
    } else {
        error_log('kategori_update: ' . $ex->getMessage());
        flash('error', 'Kategori gagal diperbarui.');
    }
}

redirect('../index.php?page=kategori_list');
