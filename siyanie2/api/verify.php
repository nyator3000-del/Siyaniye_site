<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$code = $data['code'];

$stmt = $pdo->prepare("
    SELECT * FROM email_verifications 
    WHERE user_id = ? AND code = ?
");
$stmt->execute([$user_id, $code]);

$verify = $stmt->fetch();

if (!$verify) {
    die(json_encode(["error" => "Неверный код"]));
}

if (strtotime($verify['expires_at']) < time()) {
    die(json_encode(["error" => "Код истёк"]));
}

$pdo->prepare("UPDATE users SET email_verified = 1 WHERE id = ?")
    ->execute([$user_id]);

$pdo->prepare("DELETE FROM email_verifications WHERE user_id = ?")
    ->execute([$user_id]);

echo json_encode(["success" => true]);