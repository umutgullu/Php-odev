<?php
require_once __DIR__ . '/baglanti.php';

// Kitaplar tablosundaki bütün kayıtları getir.
$kitaplar = $pdo->query('SELECT id, baslik, yazar, tur FROM kitaplar ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kişisel Kitap Koleksiyonu</title>
</head>
<body>
    <h1>Kişisel Kitap Koleksiyonu</h1>
    <p>Toplam kitap sayısı: <?= count($kitaplar) ?></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kitap Adı</th>
                <th>Yazar</th>
                <th>Tür</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kitaplar as $kitap): ?>
                <tr>
                    <?php foreach ($kitap as $deger): ?>
                        <td><?= htmlspecialchars((string) $deger, ENT_QUOTES, 'UTF-8') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
