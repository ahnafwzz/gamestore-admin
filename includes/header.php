<?php if (!defined('APP')) exit; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf" content="<?= e(csrf_token()) ?>">
    <title><?= e($judul_halaman) ?> | GameStore Admin</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%2316a34a'/%3E%3Ctext x='32' y='44' font-size='34' text-anchor='middle' fill='white' font-family='Arial' font-weight='bold'%3EG%3C/text%3E%3C/svg%3E">
    <script>
        try {
            var tema = localStorage.getItem('gs-tema') || (matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
            document.documentElement.setAttribute('data-tema', tema);
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">Game<span>Store</span><small>Admin</small></a>
        <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav" id="menu" aria-label="Menu utama">
            <a href="index.php?page=dashboard" class="<?= $page == 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
            <a href="index.php?page=berita_list" class="<?= in_array($page, ['berita_list', 'berita_edit', 'berita_detail']) ? 'aktif' : '' ?>">Berita</a>
            <a href="index.php?page=berita_add" class="<?= $page == 'berita_add' ? 'aktif' : '' ?>">Tambah Berita</a>
            <a href="index.php?page=kategori_list" class="<?= $page == 'kategori_list' ? 'aktif' : '' ?>">Kategori</a>
            <div class="nav-kanan">
                <button type="button" class="tombol-ikon" id="tombol-tema" aria-label="Ganti tema terang atau gelap"></button>
                <span class="nama-admin"><?= e($_SESSION['admin']['nama']) ?></span>
                <form method="POST" action="controller/logout.php">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-garis btn-kecil">Keluar</button>
                </form>
            </div>
        </nav>
    </div>
</header>

<main class="container konten">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipe']) ?>" role="status"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
