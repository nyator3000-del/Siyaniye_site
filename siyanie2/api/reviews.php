<?php

require_once "../config/db.php";

if(!isset($_SESSION['user_id'])){
    die;
}

$stmt = $pdo->prepare("
    INSERT INTO reviews(
        user_id,
        bag_id,
        rating,
        comment
    )
    VALUES(?,?,?,?)
");

$stmt->execute([
    $_SESSION['user_id'],
    $_POST['bag_id'],
    $_POST['rating'],
    $_POST['comment']
]);

header("Location: ../product.php?id=".$_POST['bag_id']);