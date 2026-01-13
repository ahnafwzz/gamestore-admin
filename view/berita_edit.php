<?php
if (!defined('APP')) exit;

$id = (int) ($_GET['id'] ?? 0);
$data = query_satu($conn, 'SELECT * FROM berita WHERE id = ?', 'i', [$id]);

if (!$data) {
    flash('error', 'Berita tidak ditemukan.');
    redirect('index.php?page=berita_list');
}

$lama = ambil_input_lama();
$berita = [
    'id' => $data['id'],
    'judul' => $lama['judul'] ?? $data['judul'],
    'isi' => $lama['isi'] ?? $data['isi'],
    'penulis' => $lama['penulis'] ?? $data['penulis'],
];

if ($lama) {
    $kategori_dipilih = array_map('intval', $lama['kategori'] ?? []);
} else {
    $kategori_dipilih = array_map('intval', array_column(query_semua($conn, 'SELECT kategori_id FROM berita_kategori WHERE berita_id = ?', 'i', [$id]), 'kategori_id'));
}

$aksi = 'controller/berita_update.php';
$label_tombol = 'Simpan perubahan';
?>

<div class="judul-halaman">
    <div>
        <h1>Edit berita</h1>
        <p class="muted">Diterbitkan <?= e(tanggal_indo($data['tanggal_publish'])) ?></p>
    </div>
</div>

<?php require 'view/_form_berita.php'; ?>
