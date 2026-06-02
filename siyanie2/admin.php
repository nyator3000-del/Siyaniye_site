<?php
require_once 'config/db.php';
require_once 'config/functions.php';

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    die('Доступ запрещён');
}

$usersCount = $pdo->query("
    SELECT COUNT(*)
    FROM users
")->fetchColumn();

$productsCount = $pdo->query("
    SELECT COUNT(*)
    FROM bags
")->fetchColumn();

$ordersCount = $pdo->query("
    SELECT COUNT(*)
    FROM orders
")->fetchColumn();

$salesSum = $pdo->query("
    SELECT COALESCE(SUM(total), 0)
    FROM orders
    WHERE status IN (
        'paid',
        'shipped',
        'delivered'
    )
")->fetchColumn();

$products = $pdo->query("
    SELECT
        bags.*,
        categories.name AS category_name
    FROM bags
    LEFT JOIN categories
        ON categories.id = bags.category_id
    ORDER BY bags.id DESC
")->fetchAll();

$orders = $pdo->query("
    SELECT
        orders.*,
        users.name,
        users.surname
    FROM orders
    JOIN users
        ON users.id = orders.user_id
    ORDER BY orders.id DESC
")->fetchAll();

$users = $pdo->query("
    SELECT *
    FROM users
    ORDER BY id DESC
")->fetchAll();

$reviews = $pdo->query("
    SELECT
        reviews.*,
        users.name,
        bags.name AS bag_name
    FROM reviews
    JOIN users
        ON users.id = reviews.user_id
    JOIN bags
        ON bags.id = reviews.bag_id
    ORDER BY reviews.id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Административная панель</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <h1>
            Административная панель
        </h1>

        <section class="dashboard">
            <div class="stat-card">
                <h3>Пользователи</h3>
                <p><?= $usersCount; ?></p>
            </div>

            <div class="stat-card">
                <h3>Товары</h3>
                <p><?= $productsCount; ?></p>
            </div>

            <div class="stat-card">
                <h3>Заказы</h3>
                <p><?= $ordersCount; ?></p>
            </div>

            <div class="stat-card">
                <h3>Продажи</h3>
                <p>
                    <?= number_format($salesSum, 0, '', ' '); ?>
                    ₽
                </p>
            </div>
        </section>

        <section>
            <h2>Товары</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Остаток</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <?= $product['id']; ?>
                        </td>

                        <td>
                            <img
                                src="assets/img/bags/<?= htmlspecialchars($product['image']); ?>"
                                width="80"
                                alt=""
                            >
                        </td>

                        <td>
                            <?= htmlspecialchars($product['name']); ?>
                        </td>

                        <td> <?= htmlspecialchars($product['category_name']); ?></td>

                        <td><?= number_format($product['price'], 0, '', ' '); ?> ₽</td>

                        <td> <?= $product['stock']; ?></td>

                        <td>
                            <a href="edit_product.php?id=<?= $product['id']; ?>">Изменить</a>|
                            <a href="api/delete_product.php?id=<?= $product['id']; ?>"onclick="return confirm('Удалить товар?')">
                                Удалить
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Заказы</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Покупатель</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <?= $order['id']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $order['name'] . ' ' . $order['surname']
                            ); ?>
                        </td>

                        <td>
                            <?= number_format($order['total'], 0, '', ' '); ?>
                            ₽
                        </td>

                        <td>
                            <?= htmlspecialchars($order['status']); ?>
                        </td>

                        <td>
                            <?= $order['created_at']; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Пользователи</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Роль</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <?= $user['id']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $user['name'] . ' ' . $user['surname']
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['email']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['phone']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($user['role']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Отзывы</h2>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <h4>
                        <?= htmlspecialchars($review['name']); ?>
                    </h4>

                    <p>
                        Товар:
                        <?= htmlspecialchars($review['bag_name']); ?>
                    </p>

                    <p>
                        Оценка:
                        <?= $review['rating']; ?>/5
                    </p>

                    <p>
                        <?= htmlspecialchars($review['comment']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</body>
</html>