<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once 'config/koneksi.php';
require_once 'includes/helpers.php';

if (sudah_login()) {
    redirect('index.php');
}

$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_valid()) {
        flash('error', 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    } else {
        $admin = query_satu($conn, 'SELECT id, username, nama, password_hash FROM admin WHERE username = ?', 's', [$username]);

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin'] = ['id' => $admin['id'], 'username' => $admin['username'], 'nama' => $admin['nama']];
            redirect('index.php');
        }

        flash('error', 'Username atau password salah.');
    }
    redirect('login.php');
}

$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | GameStore Admin</title>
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
<body class="halaman-login">
    <button type="button" class="tombol-ikon tombol-tema-login" id="tombol-tema" aria-label="Ganti tema terang atau gelap"></button>
    <main class="login-kartu">
        <div class="logo">Game<span>Store</span></div>
        <h1>Masuk ke panel admin</h1>
        <p class="muted">Kelola berita dan kategori game.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['tipe']) ?>" role="alert"><?= e($flash['pesan']) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-penuh">Masuk</button>
        </form>
    </main>
</body>
</html>
