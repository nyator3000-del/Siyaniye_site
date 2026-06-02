<?php

require_once "../config/db.php";

if(!isset($_SESSION['user_id'])){
    die;
}

$user_id = $_SESSION['user_id'];

$address_id = (int)$_POST['address_id'];

$stmt = $pdo->prepare("SELECT cart.*, bags.price FROM cart JOIN bags ON bags.id = cart.bag_id WHERE cart.user_id=?");

$stmt->execute([$user_id]);

$cartItems = $stmt->fetchAll();

if(!$cartItems){
    die("Корзина пуста");
}

$total = 0;

foreach($cartItems as $item){
    $total += $item['price']*$item['quantity'];
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare(" INSERT INTO orders(user_id, address_id, total) VALUES(?,?,?)");
    $stmt->execute([
    $user_id,
    $address_id,
    $total
]);

$order_id = $pdo->lastInsertId();

foreach($cartItems as $item){
    $stmt = $pdo->prepare(" INSERT INTO order_items(order_id,bag_id,price,quantity) VALUES(?,?,?,?");
    $stmt->execute([
    $order_id,
    $item['bag_id'],
    $item['price'],
    $item['quantity']
]);

}

$pdo->prepare("DELETE FROM cart WHERE user_id=?")->execute([$user_id]);
$pdo->commit();

header("Location: ../account.php");

} catch(Exception $e){
    $pdo->rollBack();
    die($e->getMessage());

}