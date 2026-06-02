<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$featured = [];
try {
    $featured = $pdo->query("SELECT * FROM bags ORDER BY id DESC LIMIT 3")->fetchAll();
} catch (Throwable $e) {
    $featured = [];
}

if (!$featured) {
    $featured = [
        ['id' => 1, 'name' => 'Вино', 'description' => 'Сумка из алых акриловых бусин', 'price' => 5000, 'image' => '/assets/img/vino.png'],
        ['id' => 2, 'name' => 'Гламур', 'description' => 'Сумка из нежных розовых акриловых бусин с вставкой из белых бусин', 'price' => 5000, 'image' => '/assets/img/glamur.png'],
        ['id' => 3, 'name' => 'Меланхолия', 'description' => 'Сумка из каштановых акриловых бусин', 'price' => 5000, 'image' => '/assets/img/melancholy.png'],
    ];
}

function productImage(array $product): string {
    $img = $product['image'] ?? '';
    if (!$img) return '/assets/img/vino.png';
    if (str_starts_with($img, '/')) return $img;
    if (str_contains($img, 'assets/')) return '/'.ltrim($img, '/');
    return '/assets/img/'.$img;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сияние — сумки ручной работы</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<main>
    <section class="hero" id="main">
        <img class="hero__title" src="/assets/img/brand.png" alt="СИЯНИЕ">
        <p class="hero__subtitle">Сумки ручной работы</p>
        <p class="hero__text">СИЯНИЕ - для тех, кто ценит эстетику в деталях и выбирает вещи, которые легко становятся частью повседневного стиля. Лаконичные формы, спокойные оттенки и продуманный дизайн. Комфортом, актуальностью и элегантностью.</p>
        <a class="btn btn--primary" href="/catalog.php">К коллекции</a>
        <a class="hero__arrow" href="#about" aria-label="Перейти к разделу о нас">↓</a>
    </section>

    <section class="about" id="about">
        <div class="about__image"><img src="/assets/img/about.jpg" alt="Синяя сумка ручной работы"></div>
        <div class="about__content">
            <span>Наша история</span>
            <h1>Мастерство ремесленников</h1>
            <p>СИЯНИЕ родилась из страсти к вечной красоте и скрупулезному мастерству исполнения. Каждое изделие в нашей коллекции является свидетельством искусства терпения, точности и креативности.</p>
            <p>Вдохновленные роскошными фактурами эпохи Возрождения, наши мастера вручную отбирают каждую бусинку, сплетая их в изысканные узоры, которые излучают элегантность. Каждый стежок рассказывает историю самоотверженности и мастерства.</p>
            <p class="about__desktop">Мы верим в создание модных вещей, которые выходят за рамки модных тенденций и становятся ценными реликвиями. Наши сумки - это не просто аксессуары; это произведения искусства, которые можно носить с собой.</p>
            <a class="about__more" href="/catalog.php">Подробнее <span>→</span></a>
        </div>
        <div class="about__stats">
            <div><strong>100%</strong><small>хендмейд</small></div>
            <div><strong>Уникальный</strong><small>дизайн</small></div>
            <div><strong>Вдохновленный</strong><small>искусством</small></div>
        </div>
    </section>

    <section class="collection" id="collection">
        <h2>Новая коллекция</h2>
        <p class="section-lead">Откройте для себя наши новейшие изделия, каждое из которых является уникальным выражением неподвластной времени красоты.</p>
        <div class="products-grid">
            <?php foreach ($featured as $i => $product): ?>
                <article class="product-card">
                    <a href="/product.php?id=<?= (int)$product['id']; ?>" class="product-card__image">
                        <img src="<?= e(productImage($product)); ?>" alt="<?= e($product['name']); ?>">
                        <span>Подробнее</span>
                    </a>
                    <h3><?= e($product['name']); ?></h3>
                    <p><?= e($product['description'] ?? 'Сумка ручной работы из акриловых бусин'); ?></p>
                    <strong>₽ <?= number_format((float)$product['price'], 0, '', '.'); ?></strong>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="gallery" id="gallery">
        <h2>Галлерея</h2>
        <div class="gallery__wrap">
            <button class="gallery__arrow" type="button" aria-label="Назад">←</button>
            <div class="gallery__grid">
                <?php for ($i=1; $i<=8; $i++): ?>
                    <img src="/assets/img/gallery-<?= $i; ?>.jpg" alt="Галерея Сияние <?= $i; ?>">
                <?php endfor; ?>
            </div>
            <button class="gallery__arrow" type="button" aria-label="Вперед">→</button>
        </div>
    </section>

    <section class="contacts" id="contacts">
        <h2>Контакты</h2>
        <p class="section-lead">У вас есть вопросы или вы заинтересованы в изготовлении изделия на заказ? Мы будем рады услышать ваше мнение!</p>
        <div class="contacts__grid">
            <div class="contacts__card">
                <h3>Свяжитесь с нами</h3>
                <p>Email: glimmer@gmail.com</p>
                <p>Phone: +7 (999) 999-99-99</p>
                <div><a href="#">Pinterest</a><a href="#">Вконтакте</a><a href="#">Telegram</a></div>
            </div>
            <form class="contacts__form" action="#" method="post">
                <input type="text" name="name" placeholder="Ваше Имя" required>
                <input type="email" name="email" placeholder="Ваш email" required>
                <textarea name="message" placeholder="Напишите сообщение..." required></textarea>
                <button class="btn btn--primary" type="submit">Отправить</button>
            </form>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
