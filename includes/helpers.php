<?php
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function ambil_input_lama()
{
    $lama = $_SESSION['input_lama'] ?? [];
    unset($_SESSION['input_lama']);
    return $lama;
}

function sudah_login()
{
    return isset($_SESSION['admin']);
}

function tanggal_indo($waktu)
{
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($waktu);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y, H:i', $t);
}

function ringkas($teks, $panjang = 110)
{
    $teks = trim(preg_replace('/\s+/', ' ', $teks));
    if (mb_strlen($teks) <= $panjang) {
        return $teks;
    }
    return mb_substr($teks, 0, $panjang) . '...';
}

function query_semua($conn, $sql, $tipe = '', $params = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $baris;
}

function query_satu($conn, $sql, $tipe = '', $params = [])
{
    $baris = query_semua($conn, $sql, $tipe, $params);
    return $baris ? $baris[0] : null;
}

function query_jalankan($conn, $sql, $tipe = '', $params = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $terpengaruh = mysqli_stmt_affected_rows($stmt);
    $id_baru = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);
    return ['terpengaruh' => $terpengaruh, 'id' => $id_baru];
}

function warna_kategori($id)
{
    return ($id * 67) % 360;
}

function validasi_berita($post)
{
    $data = [
        'judul' => trim($post['judul'] ?? ''),
        'isi' => trim($post['isi'] ?? ''),
        'penulis' => trim($post['penulis'] ?? ''),
        'kategori' => is_array($post['kategori'] ?? null) ? $post['kategori'] : [],
    ];

    $errors = [];
    if (mb_strlen($data['judul']) < 3 || mb_strlen($data['judul']) > 200) {
        $errors[] = 'Judul harus 3 sampai 200 karakter.';
    }
    if (mb_strlen($data['isi']) < 10) {
        $errors[] = 'Isi berita minimal 10 karakter.';
    }
    if (mb_strlen($data['penulis']) < 2 || mb_strlen($data['penulis']) > 100) {
        $errors[] = 'Nama penulis harus 2 sampai 100 karakter.';
    }

    return [$data, $errors];
}

function simpan_kategori_berita($conn, $berita_id, $kategori_dipilih)
{
    $valid = array_column(query_semua($conn, 'SELECT id FROM kategori'), 'id');
    query_jalankan($conn, 'DELETE FROM berita_kategori WHERE berita_id = ?', 'i', [$berita_id]);

    foreach (array_unique($kategori_dipilih) as $kategori_id) {
        $kategori_id = (int) $kategori_id;
        if (in_array($kategori_id, $valid)) {
            query_jalankan($conn, 'INSERT INTO berita_kategori (berita_id, kategori_id) VALUES (?, ?)', 'ii', [$berita_id, $kategori_id]);
        }
    }
}
