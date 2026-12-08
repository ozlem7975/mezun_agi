<?php
session_start();
require 'config/db.php';
require 'config/auth.php';
admin_gerekli();

$ben   = (int)$_SESSION['kullanici_id'];
$mesaj = '';
$hata  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    $id    = (int)($_POST['id'] ?? 0);

    if ($id === $ben) {
        $hata = 'Kendi hesabının rolünü değiştiremez veya hesabını silemezsin.';
    } elseif ($id > 0 && $islem === 'rol') {
        $rol = $_POST['rol'] ?? '';
        if (in_array($rol, ['admin', 'mezun'], true)) {
            $g = $pdo->prepare('UPDATE kullanicilar SET rol = ? WHERE id = ?');
            $g->execute([$rol, $id]);
            $mesaj = 'Rol güncellendi.';
        } else {
            $hata = 'Geçersiz rol.';
        }
    } elseif ($id > 0 && $islem === 'sil') {
        $s = $pdo->prepare('DELETE FROM kullanicilar WHERE id = ?');
        $s->execute([$id]);
        $mesaj = 'Kullanıcı silindi.';
    }
}

$kullanicilar = $pdo->query(
    'SELECT id, ad_soyad, eposta, rol, olusturma_tarihi FROM kullanicilar ORDER BY id'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi - Mezun Ağı</title>
</head>
<body>
    <h2>Kullanıcı Yönetimi</h2>
    <p><a href="panel.php">&larr; Panele dön</a></p>

    <?php if ($mesaj): ?>
        <p style="color:green;"><?= htmlspecialchars($mesaj) ?></p>
    <?php endif; ?>
    <?php if ($hata): ?>
        <p style="color:red;"><?= htmlspecialchars($hata) ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Ad Soyad</th>
            <th>E-posta</th>
            <th>Rol</th>
            <th>Kayıt Tarihi</th>
            <th>İşlemler</th>
        </tr>

        <?php foreach ($kullanicilar as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['ad_soyad']) ?></td>
                <td><?= htmlspecialchars($k['eposta']) ?></td>
                <td><?= htmlspecialchars($k['rol']) ?></td>
                <td><?= htmlspecialchars(date('d.m.Y H:i', strtotime($k['olusturma_tarihi']))) ?></td>
                <td>
                    <?php if ((int)$k['id'] === $ben): ?>
                        (sen)
                    <?php else: ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="islem" value="rol">
                            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                            <select name="rol">
                                <option value="mezun" <?= $k['rol'] === 'mezun' ? 'selected' : '' ?>>mezun</option>
                                <option value="admin" <?= $k['rol'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit">Rolü Kaydet</button>
                        </form>
                        <form method="post" style="display:inline;"
                              onsubmit="return confirm('Bu kullanıcıyı silmek istediğine emin misin? Açtığı ilanlar da silinir.');">
                            <input type="hidden" name="islem" value="sil">
                            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                            <button type="submit">Sil</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>