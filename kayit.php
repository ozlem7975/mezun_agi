<?php
session_start();
require 'config/db.php';

$hatalar  = [];
$ad_soyad = '';
$eposta   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = trim($_POST['ad_soyad'] ?? '');
    $eposta   = trim($_POST['eposta'] ?? '');
    $sifre    = $_POST['sifre'] ?? '';
    $sifre2   = $_POST['sifre2'] ?? '';

    if (mb_strlen($ad_soyad) < 3) {
        $hatalar[] = 'Ad soyad en az 3 karakter olmalı.';
    }
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = 'Geçerli bir e-posta adresi girin.';
    }
    if (strlen($sifre) < 6) {
        $hatalar[] = 'Şifre en az 6 karakter olmalı.';
    }
    if ($sifre !== $sifre2) {
        $hatalar[] = 'Şifreler eşleşmiyor.';
    }

    if (empty($hatalar)) {
        $kontrol = $pdo->prepare('SELECT id FROM kullanicilar WHERE eposta = ?');
        $kontrol->execute([$eposta]);

        if ($kontrol->fetch()) {
            $hatalar[] = 'Bu e-posta adresi zaten kayıtlı.';
        } else {
            $hash = password_hash($sifre, PASSWORD_DEFAULT);
            $ekle = $pdo->prepare('INSERT INTO kullanicilar (ad_soyad, eposta, sifre) VALUES (?, ?, ?)');
            $ekle->execute([$ad_soyad, $eposta, $hash]);
            header('Location: giris.php?kayit=ok');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Mezun Ağı</title>
</head>
<body>
    <h2>Kayıt Ol</h2>

    <?php foreach ($hatalar as $hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Ad Soyad:<br>
            <input type="text" name="ad_soyad" value="<?= htmlspecialchars($ad_soyad) ?>" required></p>
        <p>E-posta:<br>
            <input type="email" name="eposta" value="<?= htmlspecialchars($eposta) ?>" required></p>
        <p>Şifre:<br>
            <input type="password" name="sifre" required></p>
        <p>Şifre (tekrar):<br>
            <input type="password" name="sifre2" required></p>
        <button type="submit">Kayıt Ol</button>
    </form>

    <p>Hesabın var mı? <a href="giris.php">Giriş yap</a></p>
</body>
</html>