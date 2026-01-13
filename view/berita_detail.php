<?php
if (!defined('APP')) exit;

$id = (int) ($_GET['id'] ?? 0);
$berita = query_satu($conn, 'SELECT * FROM berita WHERE id = ?', 'i', [$id]);

if (!$berita) {
    flash('error', 'Berita tidak ditemukan.');
    redirect('index.php?page=berita_list');
}

$kategori = query_semua($conn, 'SELECT k.id, k.nama_kategori FROM kategori k
                                JOIN berita_kategori bk ON bk.kategori_id = k.id
                                WHERE bk.berita_id = ? ORDER BY k.nama_kategori', 'i', [$id]);
?>

<article class="kartu artikel">
    <div class="chip-baris">
        <?php foreach ($kategori as $k): ?>
            <a href="index.php?page=berita_list&amp;kategori=<?= e($k['id']) ?>" class="chip" style="--h: <?= warna_kategori($k['id']) ?>"><?= e($k['nama_kategori']) ?></a>
        <?php endforeach; ?>
    </div>
    <h1><?= e($berita['judul']) ?></h1>
    <p class="muted meta">Oleh <strong><?= e($berita['penulis']) ?></strong> &middot; <?= e(tanggal_indo($berita['tanggal_publish'])) ?></p>

    <div class="isi-artikel"><?= nl2br(e($berita['isi'])) ?></div>

    <div class="tombol-baris">
        <a href="index.php?page=berita_edit&amp;id=<?= e($berita['id']) ?>" class="btn">Edit</a>
        <button type="button" class="btn btn-bahaya" data-hapus data-url="controller/berita_delete.php"
                data-id="<?= e($berita['id']) ?>" data-nama="<?= e($berita['judul']) ?>"
                data-arah="index.php?page=berita_list">Hapus</button>
        <a href="index.php?page=berita_list" class="btn btn-garis">Kembali ke daftar</a>
    </div>
</article>
