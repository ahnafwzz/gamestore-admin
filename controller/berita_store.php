<?php
require_once '_boot.php';
wajib_login();
wajib_post('../index.php?page=berita_list');

list($data, $errors) = validasi_berita($_POST);

if (!empty($errors)) {
    flash('error', implode(' ', $errors));
    $_SESSION['input_lama'] = $data;
    redirect('../index.php?page=berita_add');
}

try {
    mysqli_begin_transaction($conn);
    $hasil = query_jalankan($conn, 'INSERT INTO berita (judul, isi, penulis) VALUES (?, ?, ?)', 'sss', [$data['judul'], $data['isi'], $data['penulis']]);
    simpan_kategori_berita($conn, $hasil['id'], $data['kategori']);
    mysqli_commit($conn);
} catch (Exception $ex) {
    mysqli_rollback($conn);
    error_log('berita_store: ' . $ex->getMessage());
    flash('error', 'Berita gagal disimpan. Coba lagi.');
    $_SESSION['input_lama'] = $data;
    redirect('../index.php?page=berita_add');
}

flash('sukses', 'Berita berhasil ditambahkan.');
redirect('../index.php?page=berita_detail&id=' . $hasil['id']);
