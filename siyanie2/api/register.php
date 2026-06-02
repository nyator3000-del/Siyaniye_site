<?php
require_once "../config/db.php";
require_once "../config/functions.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email']);
$name = trim($data['name']);
$surname = trim($data['surname']);
$phone = trim($data['phone']);
$password = $data['password'];

if (strlen($password) < 6) {
    die(json_encode(["error" => "Слишком короткий пароль"]));
}

// проверка уникальности
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$stmt->execute([$email, $phone]);

if ($stmt->fetch()) {
    die(json_encode(["error" => "Email или телефон уже используются"]));
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO users (email, name, surname, phone, password)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([$email, $name, $surname, $phone, $hash]);

$user_id = $pdo->lastInsertId();

// генерация кода
$code = strval(rand(100000, 999999));
$expires = date("Y-m-d H:i:s", time() + 600);

$stmt = $pdo->prepare("
    INSERT INTO email_verifications (user_id, code, expires_at)
    VALUES (?, ?, ?)
");

$stmt->execute([$user_id, $code, $expires]);

echo json_encode([
    "success" => true,
    "user_id" => $user_id,
    "code_debug" => $code // временно для диплома (потом убрать email отправку)
]);