<?php
declare(strict_types=1);
require __DIR__ . '/baglanti.php';

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(): never { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $authorId = (int)($_POST['author_id'] ?? 0);
            $publisherId = (int)($_POST['publisher_id'] ?? 0);
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $year = (int)($_POST['publication_year'] ?? 0);
            $isbn = trim($_POST['isbn'] ?? '');
            if ($title === '' || $authorId < 1 || $publisherId < 1 || $categoryId < 1) {
                throw new RuntimeException('Kitap adı, yazar, yayınevi ve kategori zorunludur.');
            }
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE books SET title=?, author_id=?, publisher_id=?, category_id=?, publication_year=?, isbn=? WHERE id=?');
                $stmt->execute([$title,$authorId,$publisherId,$categoryId,$year ?: null,$isbn ?: null,$id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO books (title,author_id,publisher_id,category_id,publication_year,isbn) VALUES (?,?,?,?,?,?)');
                $stmt->execute([$title,$authorId,$publisherId,$categoryId,$year ?: null,$isbn ?: null]);
            }
            redirect();
        }
        if ($action === 'delete') {
            $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            redirect();
        }
    } catch (Throwable $e) { $error = $e->getMessage(); }
}

$authors = $pdo->query('SELECT id,name FROM authors ORDER BY name')->fetchAll();
$publishers = $pdo->query('SELECT id,name FROM publishers ORDER BY name')->fetchAll();
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$editBook = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $editBook = $stmt->fetch() ?: null;
}
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT b.id,b.title,b.publication_year,b.isbn,a.name AS author,p.name AS publisher,c.name AS category
        FROM books b JOIN authors a ON a.id=b.author_id
        JOIN publishers p ON p.id=b.publisher_id JOIN categories c ON c.id=b.category_id';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE b.title LIKE :q OR a.name LIKE :q OR p.name LIKE :q OR c.name LIKE :q OR b.isbn LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY b.title COLLATE NOCASE';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $books = $stmt->fetchAll();
$total = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
?>
<!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kitaplık Yönetimi</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container">
<header class="top"><div><span class="eyebrow">KİŞİSEL KÜTÜPHANE</span><h1>Kitaplık Yönetimi</h1><p>Kitaplarını tek yerden listele ve yönet.</p></div><div class="counter"><strong><?= $total ?></strong><span>kitap kaydı</span></div></header>
<?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
<section class="panel"><div class="section-title"><div><span class="eyebrow">KAYIT FORMU</span><h2><?= $editBook ? 'Kitabı düzenle' : 'Yeni kitap ekle' ?></h2></div><?php if ($editBook): ?><a class="muted-link" href="index.php">Yeni kayıt</a><?php endif; ?></div>
<form method="post" class="form-grid">
<input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= h($editBook['id'] ?? '') ?>">
<label class="wide">Kitap adı<input name="title" required maxlength="200" value="<?= h($editBook['title'] ?? '') ?>" placeholder="Örn. Suç ve Ceza"></label>
<label>Yazar<select name="author_id" required><option value="">Yazar seçin</option><?php foreach($authors as $a): ?><option value="<?= $a['id'] ?>" <?= (int)($editBook['author_id'] ?? 0)===(int)$a['id']?'selected':'' ?>><?= h($a['name']) ?></option><?php endforeach; ?></select></label>
<label>Yayınevi<select name="publisher_id" required><option value="">Yayınevi seçin</option><?php foreach($publishers as $p): ?><option value="<?= $p['id'] ?>" <?= (int)($editBook['publisher_id'] ?? 0)===(int)$p['id']?'selected':'' ?>><?= h($p['name']) ?></option><?php endforeach; ?></select></label>
<label>Kategori<select name="category_id" required><option value="">Kategori seçin</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int)($editBook['category_id'] ?? 0)===(int)$c['id']?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></label>
<label>Basım yılı<input type="number" name="publication_year" min="1400" max="2100" value="<?= h($editBook['publication_year'] ?? '') ?>" placeholder="2024"></label>
<label>ISBN<input name="isbn" maxlength="20" value="<?= h($editBook['isbn'] ?? '') ?>" placeholder="978..."></label>
<div class="wide actions"><button class="btn primary" type="submit"><?= $editBook ? 'Değişiklikleri kaydet' : '+ Kitap ekle' ?></button></div>
</form></section>
<section class="panel"><div class="section-title"><div><span class="eyebrow">KOLEKSİYON</span><h2>Kitaplar <small>(<?= count($books) ?> sonuç)</small></h2></div><form method="get" class="search"><input name="q" value="<?= h($q) ?>" placeholder="Kitap, yazar, yayınevi ara..."><button class="btn dark">Ara</button><?php if($q!==''): ?><a class="muted-link" href="index.php">Temizle</a><?php endif; ?></form></div>
<div class="table-wrap"><table><thead><tr><th>Kitap</th><th>Yazar</th><th>Yayınevi</th><th>Kategori</th><th>Yıl</th><th>İşlemler</th></tr></thead><tbody>
<?php foreach($books as $b): ?><tr><td><strong><?= h($b['title']) ?></strong><small><?= h($b['isbn'] ?: 'ISBN belirtilmedi') ?></small></td><td><?= h($b['author']) ?></td><td><?= h($b['publisher']) ?></td><td><span class="tag"><?= h($b['category']) ?></span></td><td><?= h($b['publication_year'] ?: '—') ?></td><td><div class="row-actions"><a class="edit" href="?edit=<?= $b['id'] ?>">Düzenle</a><form method="post" onsubmit="return confirm('Bu kitabı silmek istediğinize emin misiniz?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="delete">Sil</button></form></div></td></tr><?php endforeach; ?>
<?php if(!$books): ?><tr><td colspan="6" class="empty">Aramanızla eşleşen kitap bulunamadı.</td></tr><?php endif; ?>
</tbody></table></div></section>
<footer>PHP · PDO · SQLite — İlişkisel kitap katalog sistemi</footer>
</main></body></html>
