<?php

require_once 'config/db.php';
require_once 'config/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id = ?
");

$stmt->execute([
    $_SESSION['user_id']
]);

$user = $stmt->fetch();

$stmt = $pdo->prepare("
    SELECT *
    FROM orders
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->execute([
    $_SESSION['user_id']
]);

$orders = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
</head>
<body>
    <section class="profile">
        <h2>Профиль</h2>
        <p><?= htmlspecialchars($user['name']); ?></p>

        <p><?= htmlspecialchars($user['surname']); ?></p>

        <p><?= htmlspecialchars($user['email']); ?></p>
        
        <p><?= htmlspecialchars($user['phone']); ?></p>

    </section>

    <section class="orders">
        <h2>Мои заказы</h2>
        <?php foreach ($orders as $order): ?>
            <div class="order">
                <h4> Заказ №<?= (int)$order['id']; ?></h4>

                <p>Статус:<?= htmlspecialchars($order['status']); ?></p>

                <p>Сумма:<?= number_format($order['total'], 0, '', ' '); ?> ₽</p>
            </div>
        <?php endforeach; ?>
    </section>
</body>