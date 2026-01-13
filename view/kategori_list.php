<?php
if (!defined('APP')) exit;

$kategori = query_semua($conn, 'SELECT k.id, k.nama_kategori, COUNT(bk.berita_id) AS jumlah
                                FROM kategori k
                                LEFT JOIN berita_kategori bk ON bk.kategori_id = k.id
                                GROUP BY k.id
                                ORDER BY k.nama_kategori');
?>

<div class="judul-halaman">
    <div>
        <h1>Kategori</h1>
        <p class="muted">Kelompokkan berita agar mudah dicari.</p>
    </div>
</div>

<form action="controller/kategori_store.php" method="POST" class="kartu tambah-kategori">
    <?= csrf_field() ?>
    <label for="nama_baru">Kategori baru</label>
    <div class="baris-input">
        <input type="text" id="nama_baru" name="nama_kategori" placeholder="Contoh: Esports" minlength="2" maxlength="50" required>
        <button type="submit" class="btn">Tambah</button>
    </div>
</form>

<?php if ($kategori): ?>
    <div class="kartu tanpa-padding">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Nama kategori</th>
                    <th>Jumlah berita</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kategori as $k): ?>
                    <tr data-baris>
                        <td data-label="Nama">
                            <form action="controller/kategori_update.php" method="POST" class="baris-input" id="edit-<?= e($k['id']) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e($k['id']) ?>">
                                <span class="chip" style="--h: <?= warna_kategori($k['id']) ?>">&nbsp;</span>
                                <input type="text" name="nama_kategori" value="<?= e($k['nama_kategori']) ?>" minlength="2" maxlength="50" required aria-label="Nama kategori">
                            </form>
                        </td>
                        <td data-label="Jumlah berita">
                            <a href="index.php?page=berita_list&amp;kategori=<?= e($k['id']) ?>" class="tautan"><?= e($k['jumlah']) ?> berita</a>
                        </td>
                        <td data-label="Aksi" class="kolom-aksi">
                            <button type="submit" form="edit-<?= e($k['id']) ?>" class="btn btn-kecil btn-garis">Simpan</button>
                            <button type="button" class="btn btn-kecil btn-bahaya" data-hapus
                                    data-url="controller/kategori_delete.php" data-id="<?= e($k['id']) ?>"
                                    data-nama="<?= e($k['nama_kategori']) ?>"
                                    data-catatan="<?= e($k['jumlah'] > 0 ? 'Kategori ini dipakai oleh ' . $k['jumlah'] . ' berita. Berita tidak ikut terhapus, hanya label kategorinya yang dilepas.' : 'Kategori ini belum dipakai oleh berita mana pun.') ?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="kartu kosong"><p>Belum ada kategori.</p></div>
<?php endif; ?>
