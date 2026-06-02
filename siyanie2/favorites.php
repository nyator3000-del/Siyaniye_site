<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';
if (!isset($_SESSION['user_id'])) { header('Location: /login.php'); exit; }
$stmt = $pdo->prepare('SELECT bags.* FROM favorites JOIN bags ON bags.id=favorites.bag_id WHERE favorites.user_id=? ORDER BY favorites.id DESC');
$stmt->execute([$_SESSION['user_id']]);
$favorites = $stmt->fetchAll();
function favImg(array $p): string { $img=$p['image']??''; if(!$img)return '/assets/img/vino.png'; if(str_starts_with($img,'/'))return $img; if(str_contains($img,'assets/'))return '/'.ltrim($img,'/'); return '/assets/img/'.$img; }
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Избранное — Сияние</title><link rel="stylesheet" href="/assets/css/catalog.css"></head><body>
<?php require __DIR__.'/includes/header.php'; ?>
<main class="catalog-page">
<section class="catalog-hero"><h1>Избранное</h1><p>Здесь собраны модели, которые вам понравились.</p></section>
<?php if (!$favorites): ?><section class="catalog-hero"><p>В избранном пока пусто.</p><a class="btn btn--primary" href="/catalog.php">В каталог</a></section><?php else: ?>
<div class="catalog-grid" style="max-width:1080px;margin:0 auto">
<?php foreach($favorites as $product): ?>
<article class="catalog-card"><a class="catalog-card__image" href="/product.php?id=<?= (int)$product['id']; ?>"><img src="<?= e(favImg($product)); ?>" alt="<?= e($product['name']); ?>"><span>Подробнее</span></a><div class="catalog-card__body"><h3><?= e($product['name']); ?></h3><p><?= e($product['description'] ?? 'Сумка ручной работы'); ?></p><strong>₽ <?= number_format((float)$product['price'],0,'','.'); ?></strong></div></article>
<?php endforeach; ?>
</div><?php endif; ?>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>
