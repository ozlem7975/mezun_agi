<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
giris_gerekli();

$admin_mi = ($_SESSION['rol'] === 'admin');
$ara = trim($_GET['ara'] ?? '');

if ($ara !== '') {
    $like = '%' . $ara . '%';
    $sorgu = $pdo->prepare(
        'SELECT * FROM kurumlar
         WHERE kurum_adi LIKE ? OR sektor LIKE ? OR sehir LIKE ?
         ORDER BY kurum_adi'
    );
    $sorgu->execute([$like, $like, $like]);
} else {
    $sorgu = $pdo->query('SELECT * FROM kurumlar ORDER BY kurum_adi');
}
$kurumlar = $sorgu->fetchAll();

$mesajlar = [
    'eklendi'     => 'Kurum eklendi.',
    'guncellendi' => 'Kurum güncellendi.',
    'silindi'     => 'Kurum silindi.',
];
$mesaj = $mesajlar[$_GET['mesaj'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kurumlar - Mezun Ağı</title>
</head>
<body>
    <h2>Kurumlar</h2>
    <p><a href="panel.php">&larr; Panele dön</a></p>

    <?php if ($mesaj): ?>
        <p style="color:green;"><?= htmlspecialchars($mesaj) ?></p>
    <?php endif; ?>

    <form method="get">
        <input type="text" name="ara" placeholder="Kurum, sektör veya şehir ara"
               value="<?= htmlspecialchars($ara) ?>">
        <button type="submit">Ara</button>
        <?php if ($ara !== ''): ?>
            <a href="kurumlar.php">Temizle</a>
        <?php endif; ?>
    </form>

    <p><a href="kurum_form.php">+ Yeni Kurum Ekle</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Kurum Adı</th>
            <th>Sektör</th>
            <th>Şehir</th>
            <th>Web Sitesi</th>
            <?php if ($admin_mi): ?><th>İşlemler</th><?php endif; ?>
        </tr>

        <?php if (empty($kurumlar)): ?>
            <tr><td colspan="5">Kayıtlı kurum bulunamadı.</td></tr>
        <?php endif; ?>

        <?php foreach ($kurumlar as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['kurum_adi']) ?></td>
                <td><?= htmlspecialchars($k['sektor'] ?? '') ?></td>
                <td><?= htmlspecialchars($k['sehir'] ?? '') ?></td>
                <td>
                    <?php if (!empty($k['web_sitesi'])): ?>
                        <a href="<?= htmlspecialchars($k['web_sitesi']) ?>" target="_blank" rel="noopener">
                            <?= htmlspecialchars($k['web_sitesi']) ?>
                        </a>
                    <?php endif; ?>
                </td>
                <?php if ($admin_mi): ?>
                <td>
                    <a href="kurum_form.php?id=<?= (int)$k['id'] ?>">Düzenle</a>
                    <form method="post" action="kurum_sil.php" style="display:inline;"
                          onsubmit="return confirm('Bu kurumu silmek istediğine emin misin? Kuruma bağlı staj ilanları da silinir.');">
                        <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                        <button type="submit">Sil</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>