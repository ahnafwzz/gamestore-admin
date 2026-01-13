<?php
if (!defined('APP')) exit;
// variabel: $berita (array), $kategori_dipilih (array id), $aksi (url), $label_tombol
$semua_kategori = query_semua($conn, 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');
?>
<form action="<?= e($aksi) ?>" method="POST" class="kartu form-kartu">
    <?= csrf_field() ?>
    <?php if (!empty($berita['id'])): ?>
        <input type="hidden" name="id" value="<?= e($berita['id']) ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="judul">Judul berita</label>
        <input type="text" id="judul" name="judul" value="<?= e($berita['judul']) ?>" minlength="3" maxlength="200" required>
        <small class="bantuan"><span id="hitung-judul">0</span>/200 karakter</small>
    </div>

    <div class="form-group">
        <label for="isi">Isi berita</label>
        <textarea id="isi" name="isi" rows="10" minlength="10" required><?= e($berita['isi']) ?></textarea>
    </div>

    <div class="form-group">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" value="<?= e($berita['penulis']) ?>" minlength="2" maxlength="100" required>
    </div>

    <div class="form-group">
        <span class="label">Kategori</span>
        <?php if ($semua_kategori): ?>
            <div class="checkbox-group">
                <?php foreach ($semua_kategori as $k): ?>
                    <label class="pilihan-kategori">
                        <input type="checkbox" name="kategori[]" value="<?= e($k['id']) ?>" <?= in_array($k['id'], $kategori_dipilih) ? 'checked' : '' ?>>
                        <span class="chip" style="--h: <?= warna_kategori($k['id']) ?>"><?= e($k['nama_kategori']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="muted">Belum ada kategori. <a href="index.php?page=kategori_list" class="tautan">Tambah kategori dulu</a>.</p>
        <?php endif; ?>
    </div>

    <div class="tombol-baris">
        <button type="submit" class="btn"><?= e($label_tombol) ?></button>
        <a href="index.php?page=berita_list" class="btn btn-garis">Batal</a>
    </div>
</form>
