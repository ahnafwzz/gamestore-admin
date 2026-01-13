<?php
if (!defined('APP')) exit;

$lama = ambil_input_lama();
$berita = [
    'judul' => $lama['judul'] ?? '',
    'isi' => $lama['isi'] ?? '',
    'penulis' => $lama['penulis'] ?? $_SESSION['admin']['nama'],
];
$kategori_dipilih = array_map('intval', $lama['kategori'] ?? []);
$aksi = 'controller/berita_store.php';
$label_tombol = 'Simpan berita';
?>

<div class="judul-halaman">
    <div>
        <h1>Tambah berita</h1>
        <p class="muted">Tulis kabar terbaru dunia game.</p>
    </div>
</div>

<?php require 'view/_form_berita.php'; ?>
