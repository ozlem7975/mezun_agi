<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$ara      = trim($_GET['ara'] ?? '');
$kurum_id = (int)($_GET['kurum_id'] ?? 0);

$kosullar = [];
$params   = [];

if ($ara !== '') {
    $like = '%' . $ara . '%';
    $kosullar[] = '(u.ad_soyad LIKE ? OR p.bolum LIKE ? OR p.pozisyon LIKE ? OR k.kurum_adi LIKE ?)';
    array_push($params, $like, $like, $like, $like);
}
if ($kurum_id > 0) {
    $kosullar[] = 'p.kurum_id = ?';
    $params[] = $kurum_id;
}

$sql = 'SELECT u.ad_soyad, p.bolum, p.mezuniyet_yili, p.pozisyon, k.kurum_adi, k.sehir
        FROM mezun_profilleri p
        JOIN kullanicilar u ON p.kullanici_id = u.id
        LEFT JOIN kurumlar k ON p.kurum_id = k.id'
     . ($kosullar ? ' WHERE ' . implode(' AND ', $kosullar) : '')
     . ' ORDER BY p.mezuniyet_yili DESC, u.ad_soyad';

$sorgu = $pdo->prepare($sql);
$sorgu->execute($params);
$mezunlar = $sorgu->fetchAll();

$kurumlar = $pdo->query('SELECT id, kurum_adi FROM kurumlar ORDER BY kurum_adi')->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Mezunlar - Mezun Ağı</title>
</head>
<body>
    <h2>Mezunlar</h2>
    <p><a href="panel.php">&larr; Panele dön</a></p>

    <form method="get">
        <input type="text" name="ara" placeholder="Ad, bölüm, pozisyon veya kurum ara"
               value="<?= htmlspecialchars($ara) ?>">
        <select name="kurum_id">
            <option value="0">Tüm kurumlar</option>
            <?php foreach ($kurumlar as $k): ?>
                <option value="<?= (int)$k['id'] ?>" <?= $kurum_id === (int)$k['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['kurum_adi']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrele</button>
        <?php if ($ara !== '' || $kurum_id > 0): ?>
            <a href="mezunlar.php">Temizle</a>
        <?php endif; ?>
    </form>

    <p>Toplam <?= count($mezunlar) ?> mezun listeleniyor.</p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Ad Soyad</th>
            <th>Bölüm</th>
            <th>Mezuniyet Yılı</th>
            <th>Çalıştığı Kurum</th>
            <th>Pozisyon</th>
        </tr>

        <?php if (empty($mezunlar)): ?>
            <tr><td colspan="5">Kayıtlı mezun profili bulunamadı.</td></tr>
        <?php endif; ?>

        <?php foreach ($mezunlar as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['ad_soyad']) ?></td>
                <td><?= htmlspecialchars($m['bolum'] ?? '-') ?></td>
                <td><?= htmlspecialchars((string)($m['mezuniyet_yili'] ?? '-')) ?></td>
                <td>
                    <?php if (!empty($m['kurum_adi'])): ?>
                        <?= htmlspecialchars($m['kurum_adi']) ?>
                        <?php if (!empty($m['sehir'])): ?>
                            (<?= htmlspecialchars($m['sehir']) ?>)
                        <?php endif; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($m['pozisyon'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>