<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$admin_mi = ($_SESSION['rol'] === 'admin');
$ben      = (int)$_SESSION['kullanici_id'];

$ara      = trim($_GET['ara'] ?? '');
$kurum_id = (int)($_GET['kurum_id'] ?? 0);

$kosullar = [];
$params   = [];

if ($ara !== '') {
    $like = '%' . $ara . '%';
    $kosullar[] = '(i.baslik LIKE ? OR i.aciklama LIKE ? OR k.kurum_adi LIKE ?)';
    array_push($params, $like, $like, $like);
}
if ($kurum_id > 0) {
    $kosullar[] = 'i.kurum_id = ?';
    $params[] = $kurum_id;
}

$sql = 'SELECT i.*, k.kurum_adi, k.sehir, u.ad_soyad
        FROM staj_ilanlari i
        JOIN kurumlar k ON i.kurum_id = k.id
        JOIN kullanicilar u ON i.kullanici_id = u.id'
     . ($kosullar ? ' WHERE ' . implode(' AND ', $kosullar) : '')
     . ' ORDER BY i.olusturma_tarihi DESC';

$sorgu = $pdo->prepare($sql);
$sorgu->execute($params);
$ilanlar = $sorgu->fetchAll();

$kurumlar = $pdo->query('SELECT id, kurum_adi FROM kurumlar ORDER BY kurum_adi')->fetchAll();

$mesajlar = [
    'eklendi'     => 'İlan eklendi.',
    'guncellendi' => 'İlan güncellendi.',
    'silindi'     => 'İlan silindi.',
];
$mesaj = $mesajlar[$_GET['mesaj'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Staj İlanları - Mezun Ağı</title>
</head>
<body>
    <h2>Staj İlanları</h2>
    <p><a href="panel.php">&larr; Panele dön</a></p>

    <?php if ($mesaj): ?>
        <p style="color:green;"><?= htmlspecialchars($mesaj) ?></p>
    <?php endif; ?>

    <form method="get">
        <input type="text" name="ara" placeholder="Başlık, açıklama veya kurum ara"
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
            <a href="ilanlar.php">Temizle</a>
        <?php endif; ?>
    </form>

    <p><a href="ilan_form.php">+ Yeni İlan Aç</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Başlık</th>
            <th>Kurum</th>
            <th>Açıklama</th>
            <th>Son Başvuru</th>
            <th>İlanı Açan</th>
            <th>İşlemler</th>
        </tr>

        <?php if (empty($ilanlar)): ?>
            <tr><td colspan="6">Kayıtlı ilan bulunamadı.</td></tr>
        <?php endif; ?>

        <?php foreach ($ilanlar as $i): ?>
            <?php $yetkili = $admin_mi || ((int)$i['kullanici_id'] === $ben); ?>
            <tr>
                <td><?= htmlspecialchars($i['baslik']) ?></td>
                <td>
                    <?= htmlspecialchars($i['kurum_adi']) ?>
                    <?php if (!empty($i['sehir'])): ?>
                        (<?= htmlspecialchars($i['sehir']) ?>)
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars(mb_strimwidth($i['aciklama'], 0, 100, '...')) ?></td>
                <td>
                    <?= !empty($i['son_basvuru'])
                        ? htmlspecialchars(date('d.m.Y', strtotime($i['son_basvuru'])))
                        : '-' ?>
                </td>
                <td><?= htmlspecialchars($i['ad_soyad']) ?></td>
                <td>
                    <?php if ($yetkili): ?>
                        <a href="ilan_form.php?id=<?= (int)$i['id'] ?>">Düzenle</a>
                        <form method="post" action="ilan_sil.php" style="display:inline;"
                              onsubmit="return confirm('Bu ilanı silmek istediğine emin misin?');">
                            <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                            <button type="submit">Sil</button>
                        </form>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>