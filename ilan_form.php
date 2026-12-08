<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$admin_mi = ($_SESSION['rol'] === 'admin');
$ben      = (int)$_SESSION['kullanici_id'];
$id       = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$kurumlar = $pdo->query('SELECT id, kurum_adi FROM kurumlar ORDER BY kurum_adi')->fetchAll();

$hatalar = [];
$ilan = ['kurum_id' => 0, 'baslik' => '', 'aciklama' => '', 'son_basvuru' => ''];

if ($id > 0) {
    $s = $pdo->prepare('SELECT * FROM staj_ilanlari WHERE id = ?');
    $s->execute([$id]);
    $bulunan = $s->fetch();

    if (!$bulunan) {
        die('İlan bulunamadı.');
    }
    // Sadece ilanı açan kişi veya admin düzenleyebilir
    if (!$admin_mi && (int)$bulunan['kullanici_id'] !== $ben) {
        http_response_code(403);
        die('Bu ilanı düzenleme yetkiniz yok.');
    }
    $ilan = $bulunan;
    $ilan['son_basvuru'] = $bulunan['son_basvuru'] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ilan['kurum_id']    = (int)($_POST['kurum_id'] ?? 0);
    $ilan['baslik']      = trim($_POST['baslik'] ?? '');
    $ilan['aciklama']    = trim($_POST['aciklama'] ?? '');
    $ilan['son_basvuru'] = trim($_POST['son_basvuru'] ?? '');

    if (mb_strlen($ilan['baslik']) < 3 || mb_strlen($ilan['baslik']) > 150) {
        $hatalar[] = 'Başlık 3 ile 150 karakter arasında olmalı.';
    }
    if (mb_strlen($ilan['aciklama']) < 10 || mb_strlen($ilan['aciklama']) > 5000) {
        $hatalar[] = 'Açıklama 10 ile 5000 karakter arasında olmalı.';
    }

    $kk = $pdo->prepare('SELECT id FROM kurumlar WHERE id = ?');
    $kk->execute([$ilan['kurum_id']]);
    if (!$kk->fetch()) {
        $hatalar[] = 'Lütfen listeden geçerli bir kurum seçin.';
    }

    if ($ilan['son_basvuru'] !== '') {
        $tarih = DateTime::createFromFormat('Y-m-d', $ilan['son_basvuru']);
        if (!$tarih || $tarih->format('Y-m-d') !== $ilan['son_basvuru']) {
            $hatalar[] = 'Son başvuru tarihi geçerli değil.';
        }
    }

    if (empty($hatalar)) {
        $tarih_db = $ilan['son_basvuru'] !== '' ? $ilan['son_basvuru'] : null;

        if ($id > 0) {
            $g = $pdo->prepare(
                'UPDATE staj_ilanlari SET kurum_id = ?, baslik = ?, aciklama = ?, son_basvuru = ? WHERE id = ?'
            );
            $g->execute([$ilan['kurum_id'], $ilan['baslik'], $ilan['aciklama'], $tarih_db, $id]);
            header('Location: ilanlar.php?mesaj=guncellendi');
        } else {
            $e = $pdo->prepare(
                'INSERT INTO staj_ilanlari (kullanici_id, kurum_id, baslik, aciklama, son_basvuru)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $e->execute([$ben, $ilan['kurum_id'], $ilan['baslik'], $ilan['aciklama'], $tarih_db]);
            header('Location: ilanlar.php?mesaj=eklendi');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? 'İlan Düzenle' : 'Yeni İlan' ?> - Mezun Ağı</title>
</head>
<body>
    <h2><?= $id > 0 ? 'İlan Düzenle' : 'Yeni Staj İlanı Aç' ?></h2>
    <p><a href="ilanlar.php">&larr; İlanlara dön</a></p>

    <?php foreach ($hatalar as $hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endforeach; ?>

    <?php if (empty($kurumlar)): ?>
        <p>İlan açabilmek için önce bir kurum eklemelisin.
           <a href="kurum_form.php">Kurum ekle</a></p>
    <?php else: ?>
        <form method="post">
            <p>Kurum: *<br>
                <select name="kurum_id" required>
                    <option value="">-- Kurum seçin --</option>
                    <?php foreach ($kurumlar as $k): ?>
                        <option value="<?= (int)$k['id'] ?>"
                            <?= (int)$ilan['kurum_id'] === (int)$k['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['kurum_adi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>İlan Başlığı: *<br>
                <input type="text" name="baslik" size="50"
                       value="<?= htmlspecialchars($ilan['baslik']) ?>" required></p>
            <p>Açıklama: *<br>
                <textarea name="aciklama" rows="6" cols="50" required><?= htmlspecialchars($ilan['aciklama']) ?></textarea></p>
            <p>Son Başvuru Tarihi:<br>
                <input type="date" name="son_basvuru"
                       value="<?= htmlspecialchars($ilan['son_basvuru']) ?>"></p>
            <button type="submit"><?= $id > 0 ? 'Güncelle' : 'İlanı Yayınla' ?></button>
        </form>
    <?php endif; ?>
</body>
</html>