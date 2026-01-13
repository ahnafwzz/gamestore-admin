<?php
if (!defined('APP')) exit;

$total_berita = query_satu($conn, 'SELECT COUNT(*) AS total FROM berita')['total'];
$total_kategori = query_satu($conn, 'SELECT COUNT(*) AS total FROM kategori')['total'];
$total_penulis = query_satu($conn, 'SELECT COUNT(DISTINCT penulis) AS total FROM berita')['total'];
$terbaru = query_semua($conn, 'SELECT id, judul, penulis, tanggal_publish FROM berita ORDER BY tanggal_publish DESC, id DESC LIMIT 5');
$per_kategori = query_semua($conn, 'SELECT k.id, k.nama_kategori, COUNT(bk.berita_id) AS jumlah
                                    FROM kategori k
                                    LEFT JOIN berita_kategori bk ON bk.kategori_id = k.id
                                    GROUP BY k.id
                                    ORDER BY jumlah DESC, k.nama_kategori');
$maks = 1;
foreach ($per_kategori as $k) {
    if ($k['jumlah'] > $maks) {
        $maks = $k['jumlah'];
    }
}
?>

<div class="judul-halaman">
    <div>
        <h1>Halo, <?= e($_SESSION['admin']['nama']) ?></h1>
        <p class="muted">Ringkasan konten GameStore hari ini.</p>
    </div>
    <a href="index.php?page=berita_add" class="btn">+ Tambah berita</a>
</div>

<div class="grid-stat">
    <div class="kartu stat">
        <span>Total berita</span>
        <strong><?= e($total_berita) ?></strong>
    </div>
    <div class="kartu stat">
        <span>Kategori</span>
        <strong><?= e($total_kategori) ?></strong>
    </div>
    <div class="kartu stat">
        <span>Penulis</span>
        <strong><?= e($total_penulis) ?></strong>
    </div>
</div>

<div class="grid-dua">
    <section class="kartu">
        <div class="kartu-kepala">
            <h2>Berita terbaru</h2>
            <a href="index.php?page=berita_list" class="tautan">Lihat semua</a>
        </div>
        <?php if ($terbaru): ?>
            <ul class="daftar-ringkas">
                <?php foreach ($terbaru as $b): ?>
                    <li>
                        <a href="index.php?page=berita_detail&amp;id=<?= e($b['id']) ?>"><?= e($b['judul']) ?></a>
                        <span class="muted"><?= e($b['penulis']) ?> &middot; <?= e(tanggal_indo($b['tanggal_publish'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="muted">Belum ada berita.</p>
        <?php endif; ?>
    </section>

    <section class="kartu">
        <div class="kartu-kepala">
            <h2>Berita per kategori</h2>
            <a href="index.php?page=kategori_list" class="tautan">Kelola</a>
        </div>
        <?php if ($per_kategori): ?>
            <div class="bar-daftar">
                <?php foreach ($per_kategori as $k): ?>
                    <a class="bar-baris" href="index.php?page=berita_list&amp;kategori=<?= e($k['id']) ?>">
                        <span><?= e($k['nama_kategori']) ?></span>
                        <div class="bar"><div style="width: <?= round($k['jumlah'] / $maks * 100) ?>%; --h: <?= warna_kategori($k['id']) ?>"></div></div>
                        <em><?= e($k['jumlah']) ?></em>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="muted">Belum ada kategori.</p>
        <?php endif; ?>
    </section>
</div>
