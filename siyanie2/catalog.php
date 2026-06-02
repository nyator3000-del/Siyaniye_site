<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';
$products = [];
try { $products = $pdo->query('SELECT * FROM bags ORDER BY id DESC')->fetchAll(); } catch (Throwable $e) { $products = []; }
if (!$products) {
    $products = [
        ['id'=>1,'name'=>'Вино','description'=>'Сумка из алых акриловых бусин','price'=>5000,'image'=>'/assets/img/vino.png'],
        ['id'=>2,'name'=>'Гламур','description'=>'Сумка из нежных розовых акриловых бусин с вставкой из белых бусин','price'=>5000,'image'=>'/assets/img/glamur.png'],
        ['id'=>3,'name'=>'Меланхолия','description'=>'Сумка из каштановых акриловых бусин','price'=>5000,'image'=>'/assets/img/melancholy.png'],
    ];
}
function catalogImg(array $p): string { $img=$p['image']??''; if(!$img)return '/assets/img/vino.png'; if(str_starts_with($img,'/'))return $img; if(str_contains($img,'assets/'))return '/'.ltrim($img,'/'); return '/assets/img/'.$img; }
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Каталог — Сияние</title><link rel="stylesheet" href="/assets/css/catalog.css"></head><body>
<?php require __DIR__.'/includes/header.php'; ?>
<main class="catalog-page">
  <section class="catalog-hero"><h1>Каталог</h1><p>Выберите сумку ручной работы, созданную из акриловых бусин с вниманием к каждой детали.</p></section>
  <section class="catalog-layout">
    <aside class="catalog-filter"><h2>Фильтр</h2><label>Поиск<input type="search" id="catalogSearch" placeholder="Название"></label><label>Сортировка<select id="catalogSort"><option value="default">По умолчанию</option><option value="price-asc">Сначала дешевле</option><option value="price-desc">Сначала дороже</option></select></label></aside>
    <div class="catalog-grid" id="catalogGrid">
      <?php foreach($products as $product): ?>
      <article class="catalog-card" data-name="<?= e(mb_strtolower($product['name'])); ?>" data-price="<?= (float)$product['price']; ?>">
        <a class="catalog-card__image" href="/product.php?id=<?= (int)$product['id']; ?>"><img src="<?= e(catalogImg($product)); ?>" alt="<?= e($product['name']); ?>"><span>Подробнее</span></a>
        <div class="catalog-card__body"><h3><?= e($product['name']); ?></h3><p><?= e($product['description'] ?? 'Сумка ручной работы из бусин'); ?></p><strong>₽ <?= number_format((float)$product['price'],0,'','.'); ?></strong><div class="catalog-card__actions"><button class="favorite-btn" data-id="<?= (int)$product['id']; ?>">♡</button><button class="cart-btn" data-id="<?= (int)$product['id']; ?>">В корзину</button></div></div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<script src="/assets/js/catalog.js"></script>
<?php require __DIR__.'/includes/footer.php'; ?>
