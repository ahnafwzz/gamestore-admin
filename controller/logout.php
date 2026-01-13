<?php
require_once '_boot.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_destroy();
    session_start();
    flash('sukses', 'Kamu sudah keluar.');
}

redirect('../login.php');
