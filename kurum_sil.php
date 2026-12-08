<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
admin_gerekli();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $sil = $pdo->prepare('DELETE FROM kurumlar WHERE id = ?');
        $sil->execute([$id]);
    }
}

header('Location: kurumlar.php?mesaj=silindi');
exit;