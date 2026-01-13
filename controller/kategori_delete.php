<?php
require_once '_boot.php';
header('Content-Type: application/json');
wajib_login(true);
wajib_post('', true);

$id = (int) ($_POST['id'] ?? 0);

try {
    mysqli_begin_transaction($conn);
    query_jalankan($conn, 'DELETE FROM berita_kategori WHERE kategori_id = ?', 'i', [$id]);
    $hasil = query_jalankan($conn, 'DELETE FROM kategori WHERE id = ?', 'i', [$id]);
    mysqli_commit($conn);
} catch (Exception $ex) {
    mysqli_rollback($conn);
    error_log('kategori_delete: ' . $ex->getMessage());
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus kategori.']);
    exit;
}

if ($hasil['terpengaruh'] > 0) {
    echo json_encode(['success' => true, 'message' => 'Kategori berhasil dihapus.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Kategori tidak ditemukan.']);
}
