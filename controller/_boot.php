<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/helpers.php';

function wajib_login($json = false)
{
    if (!sudah_login()) {
        if ($json) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Sesi habis, silakan login lagi.']);
            exit;
        }
        redirect('../login.php');
    }
}

function wajib_post($kembali, $json = false)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
        if ($json) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid. Muat ulang halaman.']);
            exit;
        }
        flash('error', 'Permintaan tidak valid. Coba lagi.');
        redirect($kembali);
    }
}
