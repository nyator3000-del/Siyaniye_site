<?php
    require_once "../config/db.php";

    if(!isset($_SESSION['user_id'])){
        die(json_encode(["error"=>"auth"]));
    }

    $user_id = $_SESSION['user_id'];

    $data = json_decode(file_get_contents("php://input"),true
    );

    $bag_id = (int)$data['bag_id'];

    $stmt = $pdo->prepare("INSERT IGNORE INTO favorites (user_id,bag_id) VALUES (?,?)
    ");

    $stmt->execute([
    $user_id,
    $bag_id
    ]);

    echo json_encode([
    "success"=>true
]);