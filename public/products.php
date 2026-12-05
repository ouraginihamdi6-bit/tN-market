<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$q = trim($_GET['q'] ?? '');
$category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: null;
$city = filter_input(INPUT_GET, 'city', FILTER_VALIDATE_INT) ?: null;

$pdo = db();
$sql = 'SELECT p.*, v.store_name, v.phone, v.whatsapp, c.name_ar AS category_name
        FROM products p
        JOIN vendors v ON v.id = p.vendor_id
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (p.title LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
if ($category) { $sql .= ' AND p.category_id = ?'; $params[] = $category; }
if ($city) { $sql .= ' AND p.city_id = ?'; $params[] = $city; }
$sql .= ' ORDER BY p.created_at DESC LIMIT 100';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name_ar')->fetchAll();
$cities = $pdo->query('SELECT * FROM cities ORDER BY name_ar')->fetchAll();

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المنتجات | تونس ماركت</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header"><a class="brand" href="index.php">تونس ماركت</a></header>
<main class="section">
    <form class="search filters" method="get">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="ابحث عن منتج">
        <select name="category"><option value="">كل التصنيفات</option><?php foreach ($categories as $item): ?><option value="<?= (int)$item['id'] ?>" <?= $category === (int)$item['id'] ? 'selected' : '' ?>><?= h($item['name_ar']) ?></option><?php endforeach; ?></select>
        <select name="city"><option value="">كل المدن</option><?php foreach ($cities as $item): ?><option value="<?= (int)$item['id'] ?>" <?= $city === (int)$item['id'] ? 'selected' : '' ?>><?= h($item['name_ar']) ?></option><?php endforeach; ?></select>
        <button type="submit">تصفية</button>
    </form>

    <div class="grid product-grid">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <h3><?= h($product['title']) ?></h3>
            <p><?= number_format((float)$product['price'], 3) ?> د.ت</p>
            <?php if ($product['whatsapp']): ?>
            <a class="button" href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $product['whatsapp']) ?>" target="_blank" rel="noopener">واتساب</a>
            <?php else: ?>
            <a class="button" href="tel:<?= h($product['phone']) ?>">اتصل بالبائع</a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    <?php if (!$products): ?><p>لا توجد إعلانات مطابقة حاليًا.</p><?php endif; ?>
    </div>
</main>
</body>
</html>
