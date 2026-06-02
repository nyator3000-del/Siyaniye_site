<?php
require_once "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare(" SELECT * FROM user_addresses WHERE user_id=?");

$stmt->execute([$user_id]);

$addresses = $stmt->fetchAll();
?>

<form method="POST" action="api/orders.php">
    <select name="address_id">
        <?php foreach($addresses as $address): ?>
        <option value="<?= $address['id']; ?>">
            <?= htmlspecialchars(
            $address['city']
            . ', '
            . $address['street']
            . ' '
            . $address['house']
            ); ?>
        </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Оформить заказ</button>
</form>