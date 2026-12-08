<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Düzenleme sadece admin yapabilir
if ($id > 0) {
    admin_gerekli();
}

$hatalar = [];
$kurum = ['kurum_adi' => '', 'sektor' => '', 'sehir' => '', 'web_sitesi' => ''];

if ($id > 0) {
    $s = $pdo->prepare('SELECT * FROM kurumlar WHERE id = ?');
    $s->execute([$id]);
    $bulunan = $s->fetch();
    if (!$bulunan) {
        die('Kurum bulunamadı.');
    }
    $kurum = $bulunan;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kurum['kurum_adi']  = trim($_POST['kurum_adi'] ?? '');
    $kurum['sektor']     = trim($_POST['sektor'] ?? '');
    $kurum['sehir']      = trim($_POST['sehir'] ?? '');
    $kurum['web_sitesi'] = trim($_POST['web_sitesi'] ?? '');

    if (mb_strlen($kurum['kurum_adi']) < 2 || mb_strlen($kurum['kurum_adi']) > 150) {
        $hatalar[] = 'Kurum adı 2 ile 150 karakter arasında olmalı.';
    }
    if (mb_strlen($kurum['sektor']) > 100) {
        $hatalar[] = 'Sektör en fazla 100 karakter olabilir.';
    }
    if (mb_strlen($kurum['sehir']) > 80) {
        $hatalar[] = 'Şehir en fazla 80 karakter olabilir.';
    }
    if ($kurum['web_sitesi'] !== '') {
        if (!filter_var($kurum['web_sitesi'], FILTER_VALIDATE_URL)
            || !preg_match('#^https?://#i', $kurum['web_sitesi'])
            || mb_strlen($kurum['web_sitesi']) > 200) {
            $hatalar[] = 'Web sitesi http:// veya https:// ile başlayan geçerli bir adres olmalı.';
        }
    }

    if (empty($hatalar)) {
        $sektor = $kurum['sektor'] !== '' ? $kurum['sektor'] : null;
        $sehir  = $kurum['sehir'] !== '' ? $kurum['sehir'] : null;
        $web    = $kurum['web_sitesi'] !== '' ? $kurum['web_sitesi'] : null;

        if ($id > 0) {
            $g = $pdo->prepare(
                'UPDATE kurumlar SET kurum_adi = ?, sektor = ?, sehir = ?, web_sitesi = ? WHERE id = ?'
            );
            $g->execute([$kurum['kurum_adi'], $sektor, $sehir, $web, $id]);
            header('Location: kurumlar.php?mesaj=guncellendi');
        } else {
            $e = $pdo->prepare(
                'INSERT INTO kurumlar (kurum_adi, sektor, sehir, web_sitesi) VALUES (?, ?, ?, ?)'
            );
            $e->execute([$kurum['kurum_adi'], $sektor, $sehir, $web]);
            header('Location: kurumlar.php?mesaj=eklendi');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? 'Kurum Düzenle' : 'Yeni Kurum' ?> - Mezun Ağı</title>
</head>
<body>
    <h2><?= $id > 0 ? 'Kurum Düzenle' : 'Yeni Kurum Ekle' ?></h2>
    <p><a href="kurumlar.php">&larr; Kurumlara dön</a></p>

    <?php foreach ($hatalar as $hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Kurum Adı: *<br>
            <input type="text" name="kurum_adi" size="40"
                   value="<?= htmlspecialchars($kurum['kurum_adi']) ?>" required></p>
        <p>Sektör:<br>
            <input type="text" name="sektor" size="40"
                   value="<?= htmlspecialchars($kurum['sektor'] ?? '') ?>"></p>
        <p>Şehir:<br>
            <input type="text" name="sehir" size="40"
                   value="<?= htmlspecialchars($kurum['sehir'] ?? '') ?>"></p>
        <p>Web Sitesi (https://...):<br>
            <input type="text" name="web_sitesi" size="40"
                   value="<?= htmlspecialchars($kurum['web_sitesi'] ?? '') ?>"></p>
        <button type="submit"><?= $id > 0 ? 'Güncelle' : 'Kaydet' ?></button>
    </form>
</body>
</html>