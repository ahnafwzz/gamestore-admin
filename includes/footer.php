<?php if (!defined('APP')) exit; ?>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> GameStore. Panel admin berita game.</p>
    </div>
</footer>

<dialog id="dialog-hapus" aria-labelledby="dialog-judul">
    <h2 id="dialog-judul">Hapus data?</h2>
    <p id="dialog-teks"></p>
    <div class="dialog-tombol">
        <button type="button" class="btn btn-garis" id="dialog-batal">Batal</button>
        <button type="button" class="btn btn-bahaya" id="dialog-ya">Hapus</button>
    </div>
</dialog>

<div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
