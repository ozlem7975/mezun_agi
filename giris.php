<?php
session_start();
require 'config/db.php';

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eposta = trim($_POST['eposta'] ?? '');
    $sifre  = $_POST['sifre'] ?? '';

    $sorgu = $pdo->prepare('SELECT * FROM kullanicilar WHERE eposta = ?');
    $sorgu->execute([$eposta]);
    $kullanici = $sorgu->fetch();

    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['ad_soyad']     = $kullanici['ad_soyad'];
        $_SESSION['rol']          = $kullanici['rol'];
        header('Location: panel.php');
        exit;
    } else {
        $hata = 'E-posta veya şifre hatalı.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Mezun Ağı</title>
</head>
<body>
    <h2>Giriş Yap</h2>

    <?php if (isset($_GET['kayit'])): ?>
        <p style="color:green;">Kayıt başarılı, şimdi giriş yapabilirsin.</p>
    <?php endif; ?>

    <?php if ($hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>E-posta:<br>
            <input type="email" name="eposta" required></p>
        <p>Şifre:<br>
            <input type="password" name="sifre" required></p>
        <button type="submit">Giriş Yap</button>
    </form>

    <p>Hesabın yok mu? <a href="kayit.php">Kayıt ol</a></p>
</body>
</html>