<?php
require_once "../config/db.php";
require_once "../config/functions.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'];
$password = $data['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    die(json_encode(["error" => "Неверные данные"]));
}

if ($user['email_verified'] == 0) {
    die(json_encode(["error" => "Email не подтвержден"]));
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

echo json_encode(["success" => true]);