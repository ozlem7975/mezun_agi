<?php
function giris_gerekli() {
    if (!isset($_SESSION['kullanici_id'])) {
        header('Location: giris.php');
        exit;
    }
}

function admin_gerekli() {
    giris_gerekli();
    if ($_SESSION['rol'] !== 'admin') {
        http_response_code(403);
        die('Bu sayfaya erişim yetkiniz yok.');
    }
}