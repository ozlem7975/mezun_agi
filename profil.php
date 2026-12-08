<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$ben = (int)$_SESSION['kullanici_id'];

$kurumlar = $pdo->query('SELECT id, kurum_adi FROM kurumlar ORDER BY kurum_adi')->fetchAll();

$profil = ['kurum_id' => 0, 'bolum' => '', 'mezuniyet_yili' => '', 'pozisyon' => ''];

$s = $pdo->prepare('SELECT * FROM mezun_profilleri WHERE kullanici_id = ?');
$s->execute([$ben]);
$mevcut = $s->fetch();
if ($mevcut) {
    $profil = [
        'kurum_id'       => (int)($mevcut['kurum_id'] ?? 0),
        'bolum'          => $mevcut['bolum'] ?? '',
        'mezuniyet_yili' => $mevcut['mezuniyet_yili'] ?? '',
        'pozisyon'       => $mevcut['pozisyon'] ?? '',
    ];
}

$hatalar = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profil['kurum_id']       = (int)($_POST['kurum_id'] ?? 0);
    $profil['bolum']          = trim($_POST['bolum'] ?? '');
    $profil['mezuniyet_yili'] = trim($_POST['mezuniyet_yili'] ?? '');
    $profil['pozisyon']       = trim($_POST['pozisyon'] ?? '');

    if (mb_strlen($profil['bolum']) > 100) {
        $hatalar[] = 'Bölüm en fazla 100 karakter olabilir.';
    }
    if (mb_strlen($profil['pozisyon']) > 100) {
        $hatalar[] = 'Pozisyon en fazla 100 karakter olabilir.';
    }

    $yil_db = null;
    if ($profil['mezuniyet_yili'] !== '') {
        $yil = filter_var($profil['mezuniyet_yili'], FILTER_VALIDATE_INT);
        if ($yil === false || $yil < 1970 || $yil > (int)date('Y')) {
            $hatalar[] = 'Mezuniyet yılı 1970 ile ' . date('Y') . ' arasında olmalı.';
        } else {
            $yil_db = $yil;
        }
    }

    $kurum_db = null;
    if ($profil['kurum_id'] > 0) {
        $kk = $pdo->prepare('SELECT id FROM kurumlar WHERE id = ?');
        $kk->execute([$profil['kurum_id']]);
        if (!$kk->fetch()) {
            $hatalar[] = 'Lütfen listeden geçerli bir kurum seçin.';
        } else {
            $kurum_db = $profil['kurum_id'];
        }
    }

    if (empty($hatalar)) {
        $bolum_db    = $profil['bolum'] !== '' ? $profil['bolum'] : null;
        $pozisyon_db = $profil['pozisyon'] !== '' ? $profil['pozisyon'] : null;

        $k = $pdo->prepare(
            'INSERT INTO mezun_profilleri (kullanici_id, kurum_id, bolum, mezuniyet_yili, pozisyon)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                kurum_id = VALUES(kurum_id),
                bolum = VALUES(bolum),
                mezuniyet_yili = VALUES(mezuniyet_yili),
                pozisyon = VALUES(pozisyon)'
        );
        $k->execute([$ben, $kurum_db, $bolum_db, $yil_db, $pozisyon_db]);
        header('Location: profil.php?mesaj=kaydedildi');
        exit;
    }
}

$mesaj = (($_GET['mesaj'] ?? '') === 'kaydedildi') ? 'Profilin kaydedildi.' : '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim - Mezun Ağı</title>
</head>
<body>
    <h2>Profilim</h2>
    <p><a href="panel.php">&larr; Panele dön</a></p>

    <?php if ($mesaj): ?>
        <p style="color:green;"><?= htmlspecialchars($mesaj) ?></p>
    <?php endif; ?>

    <?php foreach ($hatalar as $hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Bölüm:<br>
            <input type="text" name="bolum" size="40"
                   value="<?= htmlspecialchars($profil['bolum']) ?>"></p>
        <p>Mezuniyet Yılı:<br>
            <input type="number" name="mezuniyet_yili" min="1970" max="<?= (int)date('Y') ?>"
                   value="<?= htmlspecialchars((string)$profil['mezuniyet_yili']) ?>"></p>
        <p>Çalıştığım Kurum:<br>
            <select name="kurum_id">
                <option value="0">-- Seçilmedi --</option>
                <?php foreach ($kurumlar as $k): ?>
                    <option value="<?= (int)$k['id'] ?>"
                        <?= (int)$profil['kurum_id'] === (int)$k['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['kurum_adi']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><small>Kurumun listede yoksa önce <a href="kurum_form.php">kurum ekle</a>.</small>
        </p>
        <p>Pozisyon:<br>
            <input type="text" name="pozisyon" size="40"
                   value="<?= htmlspecialchars($profil['pozisyon']) ?>"></p>
        <button type="submit">Kaydet</button>
    </form>
</body>
</html>