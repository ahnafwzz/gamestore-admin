<?php
if (!defined('APP')) exit;

$per_halaman = 6;
$q = trim($_GET['q'] ?? '');
$kategori_filter = (int) ($_GET['kategori'] ?? 0);
$halaman_ke = max(1, (int) ($_GET['p'] ?? 1));

$where = [];
$tipe = '';
$params = [];

if ($q != '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where[] = '(b.judul LIKE ? OR b.isi LIKE ? OR b.penulis LIKE ?)';
    $tipe .= 'sss';
    array_push($params, $like, $like, $like);
}

if ($kategori_filter > 0) {
    $where[] = 'EXISTS (SELECT 1 FROM berita_kategori x WHERE x.berita_id = b.id AND x.kategori_id = ?)';
    $tipe .= 'i';
    $params[] = $kategori_filter;
}

$sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = query_satu($conn, "SELECT COUNT(*) AS total FROM berita b $sql_where", $tipe, $params)['total'];
$total_halaman = max(1, (int) ceil($total / $per_halaman));
$halaman_ke = min($halaman_ke, $total_halaman);
$offset = ($halaman_ke - 1) * $per_halaman;

$berita = query_semua(
    $conn,
    "SELECT b.id, b.judul, b.isi, b.penulis, b.tanggal_publish,
            GROUP_CONCAT(k.id, ':', k.nama_kategori ORDER BY k.nama_kategori SEPARATOR '|') AS kategori_data
     FROM berita b
     LEFT JOIN berita_kategori bk ON bk.berita_id = b.id
     LEFT JOIN kategori k ON k.id = bk.kategori_id
     $sql_where
     GROUP BY b.id
     ORDER BY b.tanggal_publish DESC, b.id DESC
     LIMIT ? OFFSET ?",
    $tipe . 'ii',
    array_merge($params, [$per_halaman, $offset])
);

$semua_kategori = query_semua($conn, 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori');

function url_halaman($p, $q, $kategori)
{
    $url = 'index.php?page=berita_list&p=' . $p;
    if ($q != '') $url .= '&q=' . urlencode($q);
    if ($kategori > 0) $url .= '&kategori=' . $kategori;
    return $url;
}
?>

<div class="judul-halaman">
    <div>
        <h1>Daftar berita</h1>
        <p class="muted"><?= e($total) ?> berita<?= ($q != '' || $kategori_filter > 0) ? ' ditemukan' : '' ?></p>
    </div>
    <a href="index.php?page=berita_add" class="btn">+ Tambah berita</a>
</div>

<form method="GET" action="index.php" class="filter-baris">
    <input type="hidden" name="page" value="berita_list">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul, isi, atau penulis..." aria-label="Cari berita">
    <select name="kategori" aria-label="Filter kategori">
        <option value="0">Semua kategori</option>
        <?php foreach ($semua_kategori as $k): ?>
            <option value="<?= e($k['id']) ?>" <?= $kategori_filter == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Cari</button>
    <?php if ($q != '' || $kategori_filter > 0): ?>
        <a href="index.php?page=berita_list" class="btn btn-garis">Reset</a>
    <?php endif; ?>
</form>

<?php if ($berita): ?>
    <div class="kartu tanpa-padding">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = $offset + 1; foreach ($berita as $b): ?>
                    <tr id="berita-<?= e($b['id']) ?>" data-baris>
                        <td data-label="No"><?= $no++ ?></td>
                        <td data-label="Judul" class="kolom-judul">
                            <a href="index.php?page=berita_detail&amp;id=<?= e($b['id']) ?>"><?= e($b['judul']) ?></a>
                            <small class="muted"><?= e(ringkas($b['isi'], 90)) ?></small>
                        </td>
                        <td data-label="Penulis"><?= e($b['penulis']) ?></td>
                        <td data-label="Tanggal"><?= e(tanggal_indo($b['tanggal_publish'])) ?></td>
                        <td data-label="Kategori">
                            <?php if ($b['kategori_data']): ?>
                                <?php foreach (explode('|', $b['kategori_data']) as $item): ?>
                                    <?php list($kid, $knama) = explode(':', $item, 2); ?>
                                    <span class="chip" style="--h: <?= warna_kategori((int) $kid) ?>"><?= e($knama) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Aksi" class="kolom-aksi">
                            <a href="index.php?page=berita_edit&amp;id=<?= e($b['id']) ?>" class="btn btn-kecil btn-garis">Edit</a>
                            <button type="button" class="btn btn-kecil btn-bahaya" data-hapus
                                    data-url="controller/berita_delete.php" data-id="<?= e($b['id']) ?>"
                                    data-nama="<?= e($b['judul']) ?>">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_halaman > 1): ?>
        <nav class="paginasi" aria-label="Halaman">
            <?php if ($halaman_ke > 1): ?>
                <a href="<?= e(url_halaman($halaman_ke - 1, $q, $kategori_filter)) ?>">&laquo; Sebelumnya</a>
            <?php endif; ?>
            <span>Halaman <?= e($halaman_ke) ?> dari <?= e($total_halaman) ?></span>
            <?php if ($halaman_ke < $total_halaman): ?>
                <a href="<?= e(url_halaman($halaman_ke + 1, $q, $kategori_filter)) ?>">Berikutnya &raquo;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php else: ?>
    <div class="kartu kosong">
        <p>Tidak ada berita<?= ($q != '' || $kategori_filter > 0) ? ' yang cocok dengan pencarianmu' : '' ?>.</p>
        <a href="index.php?page=berita_add" class="btn">Tulis berita pertama</a>
    </div>
<?php endif; ?>
