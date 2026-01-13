<?php
require_once '_boot.php';
wajib_login();
wajib_post('../index.php?page=berita_list');

$id = (int) ($_POST['id'] ?? 0);
$ada = query_satu($conn, 'SELECT id FROM berita WHERE id = ?', 'i', [$id]);
if (!$ada) {
    flash('error', 'Berita tidak ditemukan.');
    redirect('../index.php?page=berita_list');
}

list($data, $errors) = validasi_berita($_POST);

if (!empty($errors)) {
    flash('error', implode(' ', $errors));
    $_SESSION['input_lama'] = $data;
    redirect('../index.php?page=berita_edit&id=' . $id);
}

try {
    mysqli_begin_transaction($conn);
    query_jalankan($conn, 'UPDATE berita SET judul = ?, isi = ?, penulis = ? WHERE id = ?', 'sssi', [$data['judul'], $data['isi'], $data['penulis'], $id]);
    simpan_kategori_berita($conn, $id, $data['kategori']);
    mysqli_commit($conn);
} catch (Exception $ex) {
    mysqli_rollback($conn);
    error_log('berita_update: ' . $ex->getMessage());
    flash('error', 'Berita gagal diperbarui. Coba lagi.');
    $_SESSION['input_lama'] = $data;
    redirect('../index.php?page=berita_edit&id=' . $id);
}

flash('sukses', 'Berita berhasil diperbarui.');
redirect('../index.php?page=berita_detail&id=' . $id);
