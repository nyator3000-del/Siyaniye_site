<?php
    require_once "config/db.php";

    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM bags
        WHERE id=?
    ");

    $stmt->execute([$id]);

    $product = $stmt->fetch();

    if(!$product){
        die("Товар не найден");
    }

    $stmt = $pdo->prepare("
        SELECT
            reviews.*,
            users.name
        FROM reviews
        JOIN users
            ON users.id = reviews.user_id
        WHERE bag_id = ?
        ORDER BY id DESC
    ");

    $stmt->execute([$id]);
    $reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $product['name']; ?></title>
</head>
<body>
    <div class="product-page">
        <img src="assets/img/bags/<?= $product['image']; ?>" alt="">
        <div>
            <h1><?= htmlspecialchars($product['name']); ?></h1>
            <p><?= htmlspecialchars($product['description']); ?></p>
            <h2><?= number_format($product['price'],0,' ',' '); ?>₽</h2>
        
            <button class="cart-btn" data-id="<?= $product['id']; ?>">Добавить в корзину</button>
        </div>
    </div>

    <section class="reviews">
        <h2>Отзывы покупателей</h2>
        <?php foreach ($reviews as $review): ?>
            <div class="review">
                <h4><?= htmlspecialchars($review['name']); ?></h4>

                <p>Оценка:<?= (int)$review['rating']; ?>/5</p>

                <p><?= htmlspecialchars($review['comment']); ?></p>
            </div>
        <?php endforeach; ?>
    </section>
</body>
</html>