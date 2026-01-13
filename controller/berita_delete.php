<?php
require_once '_boot.php';
header('Content-Type: application/json');
wajib_login(true);
wajib_post('', true);

$id = (int) ($_POST['id'] ?? 0);

try {
    $hasil = query_jalankan($conn, 'DELETE FROM berita WHERE id = ?', 'i', [$id]);
} catch (Exception $ex) {
    error_log('berita_delete: ' . $ex->getMessage());
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus berita.']);
    exit;
}

if ($hasil['terpengaruh'] > 0) {
    echo json_encode(['success' => true, 'message' => 'Berita berhasil dihapus.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Berita tidak ditemukan.']);
}
