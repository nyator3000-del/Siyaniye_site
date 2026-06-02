<?php

require_once '../config/db.php';

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    INSERT INTO user_addresses (
        user_id,
        city,
        street,
        house,
        apartment
    )
    VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([
    $userId,
    $_POST['city'],
    $_POST['street'],
    $_POST['house'],
    $_POST['apartment']
]);

header('Location: ../account.php');
exit;