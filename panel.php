<?php
session_start();
require 'config/auth.php';
giris_gerekli();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Panel - Mezun Ağı</title>
</head>
<body>
    <h2>Hoş geldin, <?= htmlspecialchars($_SESSION['ad_soyad']) ?></h2>
    <p>Rolün: <?= htmlspecialchars($_SESSION['rol']) ?></p>

    <ul>
        <li><a href="profil.php">Profilim</a></li>
        <li><a href="mezunlar.php">Mezunlar</a></li>
        <li><a href="kurumlar.php">Kurumlar</a></li>
        <li><a href="ilanlar.php">Staj İlanları</a></li>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <li><a href="kullanicilar.php">Kullanıcı Yönetimi (Admin)</a></li>
        <?php endif; ?>
    </ul>

    <p><a href="cikis.php">Çıkış Yap</a></p>
</body>
</html>