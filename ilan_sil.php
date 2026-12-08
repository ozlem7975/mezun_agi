<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$admin_mi = ($_SESSION['rol'] === 'admin');
$ben      = (int)$_SESSION['kullanici_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $s = $pdo->prepare('SELECT kullanici_id FROM staj_ilanlari WHERE id = ?');
        $s->execute([$id]);
        $ilan = $s->fetch();

        if ($ilan) {
            // Sadece ilanı açan kişi veya admin silebilir
            if (!$admin_mi && (int)$ilan['kullanici_id'] !== $ben) {
                http_response_code(403);
                die('Bu ilanı silme yetkiniz yok.');
            }
            $sil = $pdo->prepare('DELETE FROM staj_ilanlari WHERE id = ?');
            $sil->execute([$id]);
        }
    }
}

header('Location: ilanlar.php?mesaj=silindi');
exit;